FROM php:8.3-apache

# The 'docker-php-ext-install' script simplifies the installation process
# RUN docker-php-ext-install mysqli pdo pdo_mysql

# Enable Apache rewrite module (useful for clean URLs/routing)
RUN a2enmod rewrite

# Set the working directory inside the container
WORKDIR /var/www/html

# Copy the local application code into the container's working directory
COPY src /var/www/html/

EXPOSE 80/tcp
EXPOSE 443/tcp

# -------- NEXT STEPS --------
# To build the Docker image, run the following command in the terminal:
#
# docker build -t snoopy/zodiac:1.0.01 .
#
# To run the Docker container, use:
#
# docker run -d -p 8080:80 snoopy/zodiac:1.0.01
#
