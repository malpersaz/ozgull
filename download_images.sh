#!/bin/bash

echo "Wêneyên ji servera zindî tên daxistin..."
rsync -avz ssh-w01e8e77@w01e8e77.kasserver.com:/www/htdocs/w01e8e77/bagisto-2.3.6/storage/app/public/ /home/malpersaz/Desktop/projects/htdocs/ozgull/storage/app/public/

if [ $? -eq 0 ]; then
    echo "Daxistin bi serfirazî qediya!"
else
    echo "Çewtî di dema daxistinê de çêbû!"
fi
