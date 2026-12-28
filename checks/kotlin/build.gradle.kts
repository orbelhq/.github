plugins {
    kotlin("jvm") version "2.5.0"
}

repositories {
    mavenCentral()
}

val detekt = configurations.create("detekt")
val ktlint = configurations.create("ktlint")

dependencies {
    compileOnly("dev.detekt:detekt-api:2.0.0-alpha.8")
    detekt("dev.detekt:detekt-cli:2.0.0-alpha.8")
    ktlint("com.pinterest.ktlint:ktlint-cli:1.8.0")
}

dependencyLocking {
    lockAllConfigurations()
}

kotlin {
    compilerOptions {
        allWarningsAsErrors = true
    }
}

// The checks run with java alone: starting Gradle for each of them would be slower.
tasks.register<Sync>("tools") {
    into(layout.buildDirectory.dir("tools"))
    from(detekt) { into("detekt") }
    from(ktlint) { into("ktlint") }
    from(tasks.jar) { into("rules") }
}
