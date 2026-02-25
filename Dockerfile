FROM php:8.2-cli

WORKDIR /app

COPY extract-users.php .

CMD ["php", "extract-users.php"]
