# Gabarito STI-FFLCH (DEC-000): Dockerfile padrão, sem alterações de projeto.
# Tag 8.4 por DEC-001 (lock exige PHP >= 8.4.1); a norma pede "PHP 8.3+".
FROM uspdev/uspdev-php-apache:8.4

RUN sed -i 's|/var/www/html|/var/www/html/public|' \
    /etc/apache2/sites-available/000-default.conf

USER www-data

COPY --chown=www-data . .

RUN composer install \
    --no-dev \
    --optimize-autoloader \
    --no-interaction

CMD ["apache2-foreground"]
