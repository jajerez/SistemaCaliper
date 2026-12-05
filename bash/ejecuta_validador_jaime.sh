#!/usr/bin/env bash
set -euo pipefail

numero_proceso="${1:-}"
identificador="${2:-}"
nombrearchivo="${3:-}"

# Sanitizar parámetros para impedir path traversal en rutas de log
numero_proceso="$(printf '%s' "$numero_proceso" | tr -cd 'a-zA-Z0-9._-')"
identificador="$(printf '%s' "$identificador" | tr -cd '0-9')"
nombrearchivo="$(basename -- "$nombrearchivo" | tr -cd 'a-zA-Z0-9._-')"

DIA="$(date +%d)"
MES="$(date +%m)"
ANIO="$(date +%Y)"
HORA="$(date +%H)"
MINU="$(date +%M)"
SEGUN="$(date +%S)"

if [[ -z "$numero_proceso" || "$numero_proceso" == "." || "$numero_proceso" == ".." ]]; then
  CARPETA="${ANIO}${MES}${DIA}${HORA}${MINU}${SEGUN}"
else
  CARPETA="$numero_proceso"
fi

LOGFILE="/Openfields/bash/log/logfile_${CARPETA}.log"

nohup /usr/local/bin/python3.9 /Openfields/colas/enqueue_task_caliper.py "$CARPETA" "$identificador" "$nombrearchivo" >> "$LOGFILE" 2>&1 &

echo "$CARPETA"
