# KeyBlitz (lbaw2516)

KeyBlitz is an online marketplace for buying and selling digital game keys securely and efficiently. The platform is built with Laravel, PostgreSQL, and Bootstrap, and is fully containerized using Docker.

This README provides instructions to run the final release of the project and access the system using test credentials.

---

## Requirements

- Docker
- Docker Compose (optional)

---

## Running the Application (Docker)

The production version of the application is available as a Docker image in the GitLab Container Registry.

### Pull the image
```bash
docker pull registry.gitlab.up.pt/lbaw/lbaw2526/lbaw2516:latest
```

### Run the container
```bash
docker run -d \
  -p 8000:80 \
  --name keyblitz \
  registry.gitlab.up.pt/lbaw/lbaw2526/lbaw2516:latest
```

After starting the container, the application will be available at:

**http://localhost:8000**

---

## Access Credentials

The following credentials are available for testing purposes.

### Administration Account

- **URL:** http://localhost:8000/admin
- **Email:** admin@keyblitz.com
- **Password:** admin

### User Accounts

**Role: Buyer**
- **Email:** bob@keyblitz.com
- **Password:** bob

**Role: Seller**
- **Email:** sam@keyblitz.com
- **Password:** sam

---

## Features Overview

- User authentication and registration
- Buying and selling digital game keys
- Cart and checkout system
- Wishlist and notifications
- Reviews and reputation system
- Abuse and invalid key reporting
- Administrative management tools
- Responsive and accessible user interface

---

## Technologies Used

- Laravel
- PostgreSQL
- Bootstrap 5
- JavaScript (AJAX)
- Docker

---

## Members

- José Costa, up202004823@up.pt
- José Silveira, up202200040@up.pt
- Paulo Saavedra, up202307477@up.pt
- Rodrigo Soares, up202303695@up.pt

---

