# Use the official PHP 8.4 image with the Apache web server.
# This base image provides a pre-configured environment for running PHP applications.
FROM php:8.4-apache

# --- Enable Apache's mod_rewrite ---
# This command enables the rewrite module, which is required for .htaccess
# files to process RewriteEngine and RewriteRule directives.
RUN a2enmod rewrite

# Set the working directory inside the container.
# All subsequent commands will be run from this directory.
WORKDIR /var/www/html

# Copy the application source code from your local machine to the container.
# The '.' refers to the current directory (where the Dockerfile is),
# and it will be copied into the WORKDIR defined above.
COPY --chown=www-data:www-data . /var/www/html/

# The base image already exposes port 80, so we don't need to do it again.
# Apache will be running and serving files from /var/www/html.
