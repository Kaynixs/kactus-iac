FROM wordpress:6.8-php8.3-apache
ARG APP_VERSION
ENV APP_VERSION=${APP_VERSION}
COPY version-footer.php /var/www/html/wp-content/mu-plugins/version-footer.php