terraform {
  required_providers {
    docker = {
      source  = "kreuzwerker/docker"
      version = "~> 3.0"
    }
  }
}

# Connexion à Docker Desktop sous Windows
provider "docker" {
  host = "npipe:////.//pipe//docker_engine"
}

# Réseau privé : les conteneurs se trouvent par leur nom
resource "docker_network" "reseau" {
  name = "bivouak-tf"
}

# Base de données MariaDB, remplie avec les scripts SQL au démarrage
resource "docker_image" "mariadb" {
  name = "mariadb:11"
}

resource "docker_container" "db" {
  name  = "bivouak-tf-db"
  image = docker_image.mariadb.image_id
  env = [
    "MARIADB_DATABASE=bivouak",
    "MARIADB_USER=bivouak",
    "MARIADB_PASSWORD=bivouak",
    "MARIADB_ROOT_PASSWORD=root",
  ]
  networks_advanced {
    name    = docker_network.reseau.name
    aliases = ["db"]
  }
  volumes {
    host_path      = abspath("${path.module}/../database/sql")
    container_path = "/docker-entrypoint-initdb.d"
    read_only      = true
  }
}

# Application Laravel, construite avec le Dockerfile du projet
resource "docker_image" "app" {
  name = "bivouak-app:tf"
  build {
    context    = abspath("${path.module}/..")
    dockerfile = "docker/php/Dockerfile"
  }
}

resource "docker_container" "app" {
  name  = "bivouak-tf-app"
  image = docker_image.app.image_id
  ports {
    internal = 80
    external = 8090
  }
  networks_advanced {
    name = docker_network.reseau.name
  }
  volumes {
    host_path      = abspath("${path.module}/..")
    container_path = "/var/www/html"
  }
  depends_on = [docker_container.db]
}