FROM php:8.4-apache
RUN docker-php-ext-install mysqli pdo pdo_mysql
RUN a2enmod rewrite
COPY apache.conf /etc/apache2/conf-available/app.conf
RUN a2enconf app.conf
WORKDIR /var/www/html
COPY ./src/ /var/www/html/
RUN chown -R www-data:www-data /var/www/html