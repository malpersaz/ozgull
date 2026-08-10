#!/bin/bash

# Load credentials from .env.live
if [ ! -f .env.live ]; then
    echo "Çewtî: Pelê .env.live nehat dîtin!"
    echo "Ji kerema xwe pêşî fermana ku min parve kiriye bişixulînin da ku hûn vî pelî çêkin."
    exit 1
fi

# Load variables (ignoring comments)
export $(grep -v '^#' .env.live | xargs)

if [ -z "$LIVE_DB_HOST" ] || [ -z "$LIVE_DB_DATABASE" ] || [ -z "$LIVE_DB_USERNAME" ] || [ -z "$LIVE_DB_PASSWORD" ]; then
    echo "Çewtî: Di pelê .env.live de agahiyên kêm hene! Ji kerema xwe kontrol bikin."
    exit 1
fi

LIVE_DB_PORT=${LIVE_DB_PORT:-3306}

echo "1. Daneyên ji servera zindî tên daxistin (mysqldump)..."
mysqldump --no-tablespaces -h "$LIVE_DB_HOST" -P "$LIVE_DB_PORT" -u "$LIVE_DB_USERNAME" -p"$LIVE_DB_PASSWORD" "$LIVE_DB_DATABASE" > live_dump.sql

if [ $? -ne 0 ]; then
    echo "Çewtî: Nekarî danegeha zindî dump bike! Ji kerema xwe kontrol bikin ka IP/Port û şîfre rast in û destûra we ya girêdanê heye."
    exit 1
fi

echo "2. Daneyên zindî di danegeha herêmî de tên barkirin..."
# Clean the local database first
docker compose exec -T mysql mysql -u sail -ppassword -e "DROP DATABASE IF EXISTS bagisto; CREATE DATABASE bagisto;"

# Import the dump
docker compose exec -T mysql mysql -u sail -ppassword bagisto < live_dump.sql

if [ $? -ne 0 ]; then
    echo "Çewtî: Barkirina daneyan di danegeha herêmî de bi ser neket!"
    rm -f live_dump.sql
    exit 1
fi

echo "3. Paqijkirina pelên demkî..."
rm -f live_dump.sql

echo "Serfirazî! Daneyên zindî hatin barkirin û bi danegeha herêmî re hatin hevdengkirin."
