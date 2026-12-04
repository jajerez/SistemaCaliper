
#	DIA='date +%d'
#MES='date +%m'
#ANIO='date +%Y'
#HORA='date +%H'
#MINU='date +%M'
#SEGUN='date +%S'


DIA=`date +%d`
MES=`date +%m`
ANIO=`date +%Y`
HORA=`date +%H`
MINU=`date +%M`
SEGUN=`date +%S`



#source /path/to/virtualenv/bin/activate
#python3 /Openfields/Calyper_Valida_v3.2a.py
source /path/to/virtualenv/bin/activate
/usr/bin/python3 /Openfields/Calyper_Valida_v3.2a.py
#mv /home/jjerez/Openfields/Ahusamiento_arboles/AHUSA_Arboles.xlsx /home/jjerez/Openfields/Procesados/AHUSA_Arboles$ANIO$MES$DIA$HORA$MINU$SEGUN.xlsx
