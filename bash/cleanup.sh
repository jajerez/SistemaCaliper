#!/bin/bash

# Ruta 1: Eliminar carpetas que solo contienen dígitos en el nombre
DIR1="/var/www/html/SistemaCaliper/Reportes"
find "$DIR1" -maxdepth 1 -type d -regex '.*/[0-9]+' -exec rm -rf {} +

# Ruta 2: Eliminar todo
DIR2="/Openfields/CALYPER_Valida/Reportes"
sudo rm -rf "$DIR2"/*
