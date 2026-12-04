numero_proceso=$1
identificador=$2
nombrearchivo=$3


DIA=`date +%d`
MES=`date +%m`
ANIO=`date +%Y`
HORA=`date +%H`
MINU=`date +%M`
SEGUN=`date +%S`



if [ -z "$numero_proceso" ]; then
  # Si no se proporciona el número de proceso, usar fecha y hora para nombre de carpeta y archivo de log
  CARPETA="${ANIO}${MES}${DIA}${HORA}${MINU}${SEGUN}"
  LOGFILE="/Openfields/bash/log/logfile_$CARPETA.log"
else
  # Si se proporciona el número de proceso, usarlo para nombre de carpeta y archivo de log
  CARPETA="$numero_proceso" 
  LOGFILE="/Openfields/bash/log/logfile_$CARPETA.log"
fi


source /path/to/virtualenv/bin/activate 


#nohup /usr/local/bin/python3.9 /Openfields/Calyper_Valida_v238.py "$CARPETA"  "$identificador" "$nombrearchivo">> "$LOGFILE" 2>&1 &
nohup /usr/local/bin/python3.9 /Openfields/colas/enqueue_task_caliper.py "$CARPETA" "$identificador" "$nombrearchivo">> "$LOGFILE" 2>&1 &

echo "$CARPETA"
