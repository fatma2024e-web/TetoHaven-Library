# استخدم PHP مع Apache
FROM php:8.2-apache

# فعل mod_rewrite لو هتحتاجي
RUN a2enmod rewrite

# انسخ كل الملفات للسيرفر
COPY . /var/www/html/

# خلي public هو DocumentRoot
RUN sed -i 's|/var/www/html|/var/www/html/public|g' /etc/apache2/sites-available/000-default.conf

# افتح البورت 80
EXPOSE 80

# شغل Apache
CMD ["apache2-foreground"]
