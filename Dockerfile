FROM php:8.3-apache
RUN apt-get update && apt-get install -y --no-install-recommends libzip-dev libcurl4-openssl-dev && docker-php-ext-install zip && if ! php -m | grep -qi '^curl$'; then docker-php-ext-install curl; fi && rm -rf /var/lib/apt/lists/*
RUN sed -i 's/Listen 80/Listen 10000/' /etc/apache2/ports.conf && sed -i 's/VirtualHost \*:80/VirtualHost *:10000/' /etc/apache2/sites-available/000-default.conf
RUN printf 'upload_max_filesize=8M\npost_max_size=10M\nmemory_limit=128M\nmax_execution_time=120\ndisplay_errors=Off\n' > /usr/local/etc/php/conf.d/studyai.ini
COPY api/ /var/www/html/api/
EXPOSE 10000
