# ShareRide Registration & Login Module

This project is a web application module for the **CODERWANDA Ltd** transportation system project.  
It includes user **registration** and **login** functionalities and is fully **Dockerized** for deployment.

## Project Structure
jeandedieu/
├─ src/
│ ├─ index.php
│ ├─ register.php
│ ├─ login.php
├─ Dockerfile
├─ docker-compose.yml
├─ init_db.sql
├─ Jenkinsfile
└─ README.md

## How to Run

1. Build and run containers:
   ```bash
   docker-compose up -d --build


    Access the app:

        Web: http://localhost:8080

Adminer (DB): http://localhost:8081

    Login to MySQL in Adminer with:

        Server: reg12345_db

        User: root

        Password: rootpassword

    Replace reg12345 with your registration number everywhere.

DevOps Pipeline

A Jenkinsfile defines CI/CD stages:
Checkout → Build → UnitTest → Docker Compose Up → Deploy.
