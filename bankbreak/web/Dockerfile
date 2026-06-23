FROM php:8.1-apache
RUN apt-get update && apt-get install -y sqlite3 libsqlite3-dev nmap curl wget && docker-php-ext-install pdo pdo_sqlite
COPY . /var/www/html/
RUN chmod -R 755 /var/www/html
EXPOSE 80
