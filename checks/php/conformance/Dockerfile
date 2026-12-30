FROM composer:2@sha256:e9b7acaf51666397cca0df2e570b7e1bf01a3bb8154737244025b6e215baaa0e AS composer
FROM docker:29-cli@sha256:cc8dfc3346c62e18fef4a763004e6a4a09edbe23c2796b5a531bc416fea27439 AS docker

FROM golang:1.27@sha256:3e9fdd830830e9c6005d172aefd8a14aa1fd193c9975c6cb244b7810173f6d1a AS suite
COPY --from=suite-code . /code
RUN CGO_ENABLED=0 go build -C /code -o /conformance .

FROM dunglas/frankenphp:1-php8.5@sha256:844173728f930a0d5ce86a2b75255b32966b57842f2a302c63fa2c13db687ffb AS witness
RUN apt-get update && apt-get install --yes --no-install-recommends unzip && rm -r /var/lib/apt/lists/*
COPY --from=composer /usr/bin/composer /usr/local/bin/
COPY --from=docker /usr/local/bin/docker /usr/local/bin/
COPY --from=docker /usr/local/libexec/docker/cli-plugins /usr/local/libexec/docker/cli-plugins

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

COPY --from=suite /conformance /usr/local/bin/

FROM witness AS coverage
ADD --checksum=sha256:23255c8c9335a9636ccb743f5302436a97a582a0bbde9869485be911bbc15da8 \
    https://pecl.php.net/get/pcov-1.0.12.tgz /pcov.tgz
COPY --from=checks pcov.patch /
# Without this patch, PCOV crashes or loses lines when the threads of FrankenPHP answer requests together.
RUN tar --extract --file /pcov.tgz --directory / && patch --directory /pcov-1.0.12 --strip 1 --input /pcov.patch \
    && install-php-extensions /pcov-1.0.12
# PHPUnit brings the library that counts the lines. It stays away from the code of the core.
COPY composer.json composer.lock /library/
RUN composer install --working-dir=/library --no-interaction --no-progress
COPY --from=checks save-coverage.php coverage.ini /usr/local/etc/php/conf.d/
