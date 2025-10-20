FROM registry.lehrermarktplatz.de/php:8.0-all-xdebug

COPY behat.phar /usr/local/bin/behat

RUN chmod +x /usr/local/bin/behat \
    && chmod -R 777 /tmp

WORKDIR /tmp

ENTRYPOINT ["/usr/local/bin/behat"]
