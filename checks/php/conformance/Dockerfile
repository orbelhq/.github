ARG project=project

FROM composer:2@sha256:e9b7acaf51666397cca0df2e570b7e1bf01a3bb8154737244025b6e215baaa0e AS composer
FROM docker:29-cli@sha256:cc8dfc3346c62e18fef4a763004e6a4a09edbe23c2796b5a531bc416fea27439 AS docker
FROM mysql:26.10@sha256:fc2e8fbc84d4faa389a761fa6033df1b4a40b21b4dc50b69eb5c2a8b0ac8adc3 AS mysql
FROM postgres:18@sha256:6ffe8a1f493d046f17c6ba72238347d9b9c63bf90d1dd385ecee394942eaf8bc AS postgresql

FROM golang:1.27@sha256:3e9fdd830830e9c6005d172aefd8a14aa1fd193c9975c6cb244b7810173f6d1a AS go

FROM go AS suite
COPY --from=suite-code . /code
RUN CGO_ENABLED=0 go build -C /code -o /conformance .

FROM go AS speed
COPY --from=speed-code . /code
RUN go build -C /code -o /speed .
ENTRYPOINT ["/speed"]

FROM dunglas/frankenphp:1-php8.5@sha256:844173728f930a0d5ce86a2b75255b32966b57842f2a302c63fa2c13db687ffb AS project
RUN apt-get update && apt-get install --yes --no-install-recommends libncurses6 unzip && rm -r /var/lib/apt/lists/*
COPY --from=composer /usr/bin/composer /usr/local/bin/
COPY --from=docker /usr/local/bin/docker /usr/local/bin/
COPY --from=docker /usr/local/libexec/docker/cli-plugins /usr/local/libexec/docker/cli-plugins
COPY --from=mysql /usr/bin/mysql /usr/bin/mysqldump /usr/local/bin/
COPY --from=postgresql /usr/lib/postgresql/18/bin/pg_dump /usr/lib/postgresql/18/bin/pg_restore \
    /usr/lib/postgresql/18/bin/psql /usr/local/bin/
# psql refuses the older libpq of Debian.
COPY --from=postgresql /usr/lib/*/libpq.so.5 /usr/local/lib/
RUN ldconfig

COPY composer.json /core/
RUN install-php-extensions $(php -r ' \
    $required = json_decode(file_get_contents("/core/composer.json"), true)["require"]; \
    echo implode(" ", preg_filter("/^ext-/", "", array_keys($required)));')

COPY . /core
RUN mv /core/tests/Witness /witness && rm -r /core/tests
WORKDIR /witness
# The witness receives a copy of the core, as a project receives a package.
RUN composer config repositories.core --json '{"type": "path", "url": "/core", \
        "options": {"symlink": false, "versions": {"orbel/framework": "dev-tested"}}}' \
    && composer require --no-interaction --no-progress orbel/framework:dev-tested

FROM project AS package
COPY --from=package-code . /package
RUN mv /package/tests/Witness/* . && rm -r /package/tests
ENV COMPOSER_MIRROR_PATH_REPOS=1
# Each folder that the package adds is a project, with its own composer.json.
RUN composer config --working-dir=/core version 4.x-dev && composer config --working-dir=/package version dev-tested \
    && package=$(composer config --working-dir=/package name) \
    && for project in */composer.json; do \
        cd "/witness/${project%/*}" && composer config repositories.core path /core \
            && composer config repositories.package path /package \
            && composer require --no-interaction --no-progress "$package:dev-tested" \
                orbel/framework:4.x-dev || exit 1; \
    done

FROM $project AS witness
COPY --from=suite /conformance /usr/local/bin/

FROM witness AS coverage
ADD --checksum=sha256:23255c8c9335a9636ccb743f5302436a97a582a0bbde9869485be911bbc15da8 \
    https://pecl.php.net/get/pcov-1.0.12.tgz /pcov.tgz
COPY --from=checks pcov.patch /
# Without this patch, PCOV crashes or loses lines when the threads of FrankenPHP answer requests together.
RUN tar --extract --file /pcov.tgz --directory / && patch --directory /pcov-1.0.12 --strip 1 --input /pcov.patch \
    && install-php-extensions /pcov-1.0.12
# PCOV leaves out every file, except those of the core, or of the package when there is one.
RUN code=/core && if [ -d /package ]; then code=/package; fi \
    && name=$(composer config --working-dir="$code" name) \
    && printf 'pcov.exclude = "~^(?!.*/vendor/%s/src/)~"\n' "$name" > /usr/local/etc/php/conf.d/measured.ini
COPY --from=checks save-coverage.php coverage.ini /usr/local/etc/php/conf.d/
