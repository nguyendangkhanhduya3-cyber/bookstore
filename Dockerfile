FROM php:8.2-apache
RUN docker-php-ext-install pdo_mysql
COPY site/ /var/www/html/
COPY init.php seed.sql /app/
COPY start.sh /app/
RUN sed -i 's/\r$//' /app/start.sh
CMD ["sh","/app/start.sh"]
