#!/usr/bin/env python
# coding: utf-8

# In[1]:


# CALyPER-0-PROGRAMA PRINCIPAL - Prog-1 (Prog de inicio)
# Calyper_Valida_v100
# Este programa no ocupa el trozador pero puede evaluar culaquier modelo de volumen total de arbol
# Es producto de un programa para Bosque Nativo de la CONAF
# Este programa debe leer la planilla : TABLAS-VOLUMEN.xlsx
# Version del 12-Febrero del 2024
# Esta version corrige una serie de problemas que aparecieron de Nov-2022 producto de nuevas versiones y actualizaciones
# Compilado con Pyinstaller 6.3.0
#-----------------------------------------------------------------------------------------


# In[2]:


#========================================================================================================
# ESTA VERSION Calyper_Valida_v123.pynb HACE UN CAMBIO DE CLAVE DEJANDO LA SPP AL FINAL DE LA CLAVE
#========================================================================================================
# En este programa no se escribe el archivo de entrada al trozador
        # df_calyper.to_excel(path3 + file_caliper ,'Inventario', index=False, header=True)
        # os.rename( path3 + file_caliper , path3 + bb0 + '_Trozador' + '.xlsx')


# In[2]:


#print('     ----------------------------------')
#print('      INICIO DEL PROCESO --------------')
#print('     ----------------------------------')
# PROGRAMA PLOT - Calyper Parcelas
import sys
import os

import os.path
from os import remove
from os import path
## import pathlib

import zipfile
import shutil
import re       

from celery import Celery

# Configurar Celery
app = Celery('Calyper_Valida_v4_cola', broker='redis://localhost:6379/0')
app.conf.worker_concurrency = 2  # Configuración opcional

@app.task
def write_report(numero_proceso: str = None, minutos: str = None, nombreArchivo: str = None):
    
    # Verificar si se proporcionó un parámetro para el nombre de la carpeta
    pathresultado = '/var/www/html/SistemaCaliper/Reportes/'
    if numero_proceso and numero_proceso.lower() != 'null':
        pathresultado = os.path.join(pathresultado, numero_proceso)
        pathresultado = pathresultado + "/"
        if not os.path.exists(pathresultado):
            os.makedirs(pathresultado)
            print(f"Carpeta '{pathresultado}' creada.")
        else:
            print(f"La carpeta '{pathresultado}' ya existe.")
        

    else:
        print("No se proporcionó el nombre de la carpeta. Continuando sin crear carpeta adicional.")
    print('EL DIRECTORIO DE SALIDA......' , pathresultado ,  'OK')

    
    #!/usr/bin/env python
    # coding: utf-8

    # In[1]:


    #-----------------------------------------------------------------------------------------
    # CALyPER-0-PROGRAMA PRINCIPAL - Prog-1 (Prog de inicio)
    #-----------------------------------------------------------------------------------------


    # In[ ]:





    # In[2]:


    #print('     ----------------------------------')
    #print('      INICIO DEL PROCESO --------------')
    #print('     ----------------------------------')
    # PROGRAMA PLOT - Calyper Parcelas

    ##################################################
    # Switch para generar o no los archivos que permiten corren el programa TROZADOR en Fortran
    # fortran='si' genera los archivos que correra el trozador en Fortran, de lo contrario los borrara
    fortran='no'
    fortran1='no' # (si----> genera este archivo "Parcelas_Output.xlsx" que tiene los headers )
    ##################################################
    zprog=0  # (0) : No corre trozador
            # (1) : Ejecuta Trozador 
    ##################################################
    if zprog == 1:
        fortran='si'


    # In[3]:


    # EL ARCHIVO DE PARCELAS DE INVENTARIO SE LEE CON EL DATAFRAME : df21


    # In[4]:


    #$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$
    # MEJORAS DEL PROG
    #$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$
    # cambiar la lectura de los programas internos por Import

    # VER CUANTO AGUANTA EL ANCHO DE CADA COLUMNA

    # Excel----------------> ajustar todas las columnas
    # TRATAR de eliminar lineas de codigo del prog de regresion
    # Paginar pdf
    # graficos de calor
    # coef variacion
    # ver si se pueden usar los otros campos (DATA1, DATA2)

    # Empaquetar los archivos de salida

    # agregar % perdidas producto
    # compilador python
    # ** calyper con fortran

    # chequear H de arb dom

    # Consultar JJerez por datos read coeficientes
    # Generico ??
    #$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$$


    # In[5]:


    
    # In[ ]:





    # In[6]:
    # minutos = None
    # if len(sys.argv) > 2:
    #     minutos = sys.argv[2]  # Segundo parámetro: minutos
    #     print(f"Minutos recibidos: {minutos}")
    # else:
    #     minutos = None
    #     print("No se recibieron minutos adicionales.")

    # Extrae el nombre del archivo de parcelas en formato Excel
    #arch_parcelas0='/OPENFIELDS/CALYPER_Valida/Parcelas_Inventario/Test1.xlsx'
    #numero_proceso = sys.argv[1]
    with open(f'/Openfields/CALYPER_Valida/Parcelas_Inventario/zz_paso_{numero_proceso}_{minutos}.txt', "r") as file:
        arch_parcelas0 = file.readline()

    # Borra archivo txt que contiene el nombre del archivo de parcelas seleccionado en el MENU
    os.remove(f'/Openfields/CALYPER_Valida/Parcelas_Inventario/zz_paso_{numero_proceso}_{minutos}.txt') 
    print('<<<<<< ARCHIVO DE PARCELAS A PROCESAR >>>>>> ')

    arch_parcelas_zz=arch_parcelas0.replace(' )','')
    print("'" + arch_parcelas_zz + "'" + "\n" )


    # In[7]:


    head, tail = os.path.split(arch_parcelas0)
    arch_parcelas0=tail    # Nombre del archivo + .xlsx
    head1= head.replace("/", "\\")+'\\'


    # In[ ]:





    # In[8]:


    from datetime import datetime
    ahora = datetime.now()
    tt    = ahora.strftime("%d-%m-%y %H:%M:%S")  
    print(' (100/6) z-Validacion de datos 1 ' )


    # In[9]:


    # 13-Dic-2021
    # Esta version esta funcionando bien y corrige el problema de las fechas con:
    # df21['Fecha-Inv'] = pd.to_datetime(df21['Fecha-Inv'])

    # ARCHIVO DE ENTRADA
    # df21 : df del archivo de parcelas
    # Plot_La Arena-Nitens-1787.xlsx :(Archivo original de las parcelas de inventarios)
    # arch_parcelas0                 : Nombre interno de archivo

    # ARCHIVO DE SALIDA (no genera ningun archivo de salida, solo un directorio de salida):

    # Directorio de entrada: C:\Jupyter\Caliper\Caliper_input\\
    # Directorio salida    : C:\Jupyter\Caliper\Caliper_reportes\\   + Nombre archivo Entrada + Fecha-Hora

    # ACCIONES DEL PROGRAMA
    # (1) Chequea que existe el archivo de parcelas de terreno.
    # (2) Chequea que el archivo de parcelas Excel tenga los nombres correctos de Hojas.
    # (3) Chequea que el archivo de parcelas Excel tenga los nombres correctos de las columnas.
    # (4) Valida que las todas las columnas tengan el mismo numero de registros.
    # (5) Valida que las columnas numericas no tengan datos alfanumericos.

    # No escribe ningun archivo, solo crea el directorio de salida para los archivos de resultado.
    # modeloH=3 # El modelo de altura se define en el PROG: Caliper1_Validac_vxx

    # Adicionalmente corre los siguientes programas:
    # Caliper1_Validac_v06.ipynb     : Validaciones de rango de parcelas de inventario
    # Caliper3_Graficos_v06.ipynb    : Grafica estadigrafos por parcela
    # Caliper4_Regres_v04.ipynb      : Modelos de regresion DAP-H
    # Caliper5_Estadif_v37.ipynb     : Calculo de estadigrafos de las parcelas de inventario

    # Para definir una funcion de error
    # def caliper():
    #   <codigo PROG> indentado

    # Al final del PROG agregar esto
    # try:
    #    caliper()
    #except:
    #    print('error caliper fallo')


    # In[10]:


    #-----------------------------------------------------------------
    # Revisar este problema que se produce con el programa Estadif
    #-----------------------------------------------------------------
    #C:\Users\jfceugenio\anaconda3\lib\site-packages\pandas\core\generic.py:3887:
    #PerformanceWarning: dropping on a non-lexsorted multi-index without a level parameter may impact performance.
    #  obj = obj._drop_axis(labels, axis, level=level, errors=errors)


    # In[11]:


    # CONTROL DE ERRORES
    # + (1) *** VALIDA EL LARGO DEL NOMBRE DEL ARCHIVO DE PARCELAS (max 55 caracteres) ***
    # + (24) *** VALIDACION DE LOS NOMBRES DE LAS HOJAS DE LA PLANILLA DE PARCELAS *** 
    # + (25) *** VALIDACION DE LOS NOMBRES DE LAS COLUMNA(S) DE LA HOJA [Inventario] *** 
    # + (26) *** VALIDACION DEL NUMERO DE REGISTROS *** 
    # + (27) *** LA HOJA [Inventario] DEL ARCHIVO DE PARCELAS TIENE 35 COLUMNAS ***
    # + (28) *** FORMATO CORRECTO DE LA COLUMNA [Fecha-Inv] ***
    # + (29) *** NO HAY COLUMNAS NUMERICAS CON VALORES NO NUMERICOS ***
    # + (21) *** HAY PARCELAS FUERON REALIZADAS EN MAS DE UN DIA ***
    # + (22) *** CHEQUEO DE SUPERFICIES DE PARCELAS ***
    # + (6) *** EL ARCHIVO DE PARCELAS TIENE MAS DE 102 RODALES ***
    # + (5) *** RANGOS DE VALIDACION *** - [Hoja Validacion]
    # (11a) *** VALIDACION DE LA CALIDAD 1       *** - Hoja [Inventario: valores (1,9)   (Columna P) ]
    # + (20) *** VALIDACION DE LA MARCA DE RALEOS *** - Hoja [Inventario: valores (0,1,b) (Columna O) ]
    # + (7) *** LECTURA DEL ESQUEMA DE TROZADO *** - Hoja [Esquema Trozado: (B2-B4) Altura tocon, Ancho sierra, D_Util ]
    # + (9) *** LECTURA DEL ESQUEMA DE TROZADO *** - Hoja [Esquema Trozado: Columna B -Diametro de Troza ]
    # + (10) *** LECTURA DEL ESQUEMA DE TROZADO *** - Hoja [Esquema Trozado: Columna C -Largo de producto ]
    # + (12) *** LECTURA DEL ESQUEMA DE TROZADO *** - Hoja [Esquema Trozado: Columna D -Sobre Largo de producto ]
    # + (13) *** LECTURA DEL ESQUEMA DE TROZADO *** - Hoja [Esquema Trozado: Columna E -Rango 1 Calidad Troza (1,9) ]
    # + (14) *** LECTURA DEL ESQUEMA DE TROZADO *** - Hoja [Esquema Trozado: Columna F -Rango 2 Calidad Troza (1,9) ]
    # + (15) *** LECTURA DEL ESQUEMA DE TROZADO *** - Hoja [Esquema Trozado: Columna G -Marca de Poda (0,1) ]
    # + (16) *** LECTURA DEL ESQUEMA DE TROZADO *** - Hoja [Esquema Trozado: Columna H -Unidad de Volumen (m3,JAS) ]
    # + (17) *** LECTURA DEL ESQUEMA DE TROZADO *** - Hoja [Esquema Trozado: Columna I -Factor descuento Vol (0,1.5) ]
    # + (18) *** ID DEL MODELO DE AHUSAMIENTO   *** - Hoja [Modelo de Ahusamiento: (celda B2) ]
    # + (19) *** COEFICIENTES DE AHUSAMIENTO    *** - Hoja [Modelo de Ahusamiento: columna B (celdas B7-B14) ]
    # + (23) *** CHEQUEO DE NUMERO MINIMO DE ALTURAS MEDIDAS POR RODAL *** (calculo del modelo de regresion)
    # + (2) *** CHEQUEO DE DAP = 0
    # + (3) *** CHEQUEO DE lineas en blanco
    # + (4) *** CHEQUEO DE formato de la fecha
    # + (8) *** ERROR EN LA LECTURA NOMBRE DE PRODUCTO

    # El programa se ha probado sin problemas con:
    # 140.000 arboles
    # 1.300 rodales
    # 7.000 parcelas


    # In[13]:


    import pandas as pd
    import numpy as np

    #from sklearn.metrics import r2_score
    #import scipy
    #from scipy.optimize import leastsq

    import openpyxl
    from openpyxl import load_workbook
    from openpyxl import Workbook
    from openpyxl.styles import Font, Color, Alignment, Border, Side, colors, PatternFill
    from openpyxl.comments import Comment
    from openpyxl.styles.borders import Border, Side, BORDER_THIN

    import math
    import matplotlib.pyplot as plt
    from matplotlib import pyplot as plt
    plt.rc('figure', max_open_warning = 0) # Evita los warnings de muchos graficos abiertos

    import seaborn as sns; sns.set(color_codes=True)

    import matplotlib.backends.backend_pdf
    from PyPDF2 import PdfMerger

    import warnings # Ignora warnings de droping
    warnings.filterwarnings("ignore")
    #### warnings.filterwarnings(action= 'ignore')
    # warnings.simplefilter("ignore", UserWarning)
    # warnings.simplefilter(action='ignore', category=pd.errors.PerformanceWarning)

    thin_border = Border(
        left=Side(border_style=BORDER_THIN, color  ='00000000'),
        right=Side(border_style=BORDER_THIN, color ='00000000'),
        top=Side(border_style=BORDER_THIN,   color ='00000000'),
        bottom=Side(border_style=BORDER_THIN, color='00000000')) 
    #   bottom=Side(border_style=BORDER_THIN, color='00FF0000')) # Pone marco rojo


    # In[14]:


    # RUTINA PARA FORMATEAR numeros- FORMAT2
    def format2(cols,wws,ff):
        for col in cols:
            columna = wws[col]
            if ff == 1:
                for cell in columna:
                    cell.number_format='#,##0.0 ; [Red]-#,##0.0'
            elif ff == 2:
                for cell in columna:
                    cell.number_format='#,##0'
            elif ff == 3:
                for cell in columna:
                    cell.number_format='#,##0.00000;[Red]-#,##0.0000'
            elif ff == 4:
                for cell in columna:
                    cell.number_format='#,##0.00'


    # In[15]:


    ahora0 = datetime.now()
    ahora = datetime.now()
    t_proc00 = ahora.strftime("%m-%d-%y %H:%M:%S")
    #t_proc00 = t_proc00.replace(':', '-')
    t_ini= t_proc00
    #fecha_proc=t_proc00


    # In[15]:


    # DIRECTORIOS
    path1='/Openfields/CALYPER_Valida/Parcelas_Inventario/'      # Directorio entrada
    #path1= head1
    path2='/Openfields/CALYPER_Valida/Reportes/'   # Directorio salida
    path4='/Openfields/CALYPER_Valida/Tablas_Volumen/' # Directorio de los modelos de Volumen: 'Modelos-Volumen.xlsx'
    #++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++


    # In[16]:


    # Tiempo proceso 1
    ahora = datetime.now()
    fecha = ahora.strftime("%d-%m-%Y_%H:%M:%S")
    fecha1 = fecha.replace(':', '')
    fecha1 = fecha1.replace('-', '')
    #fecha1 = fecha1.replace(' ', ' ]-[ h')
    #fecha1  = fecha1.replace(' ', '-( ')

    t_proc0=fecha
    t_proc0= '1/5 Calyper_Valida_vxx       : ' + t_proc0


    # In[17]:


    # archi0.write - Nombre archivo txt de Parametros: (0)-PARAMETROS_del_proceso------[ nombre archivo.xlsx ].txt
    # archi1.write - Nombre archivo txt de Validacion: (1)-REPORTE_Errores_Parcelas-[ nombre archivo.xlsx ].txt


    # In[18]:


    # CREA EL DIRECTORIO DONDE SERAN ESCRITOS TODOS LOS ARCHIVOS DE SALIDA

    # EL NOMBRE DEL DIRECTORIO SERA EL PREFIJO DEL NOMBRE DEL ARCHIVO DE PARCELAS
    # CADA INVENTARIO TENDRA SU PROPIO DIRECTORIO DE SALIDA AL QUE SE LE AGREGA LA HORA

    #bb = os.path.splitext(arch_parcelas0) # Aplica funcion para separar prefijo y extension del archivo
    bb = os.path.splitext(tail) # Aplica funcion para separar prefijo y extension del archivo

    newdir=bb[0]    # newdir es el prefijo del archivo de las parcelas con que se creara un nuevo directorio
    #dirName = path2 + newdir + '_[ ' + fecha1 + ' ]'
    dirName = path2 + fecha1 + '_' + newdir
    dirName2= pathresultado + fecha1 + '_' + newdir
    # CREA EL DIR DE SALIDA CON LA FECHA Y HORA
    if not os.path.exists(dirName):
        os.makedirs(dirName)
    #    print("Directory " , dirName ,  " Created ")
    else:    
        print('EL DIRECTORIO DE SALIDA......' , dirName ,  'YA EXISTE')

    path3=dirName+'/'
    path5=dirName2+'/'
    # In[19]:
    directory_to_zip_in_pro = path3
    base_dir_inpro = os.path.basename(directory_to_zip_in_pro.rstrip('/'))
    base_name_inpro = re.sub(r'(.+?)_\d{14}_\d{6}$', r'\1', base_dir_inpro)
    zip_name_inpro = base_name_inpro + "_inprocess"
    
    # Create empty directory
    temp_dir = f'/var/www/html/SistemaCaliper/Reportes/{numero_proceso}/{zip_name_inpro}'
    print(f"Creando directorio temporal en: {temp_dir}") 
    if not os.path.exists(temp_dir):
        os.makedirs(temp_dir)
        print(f"Directorio temporal creado exitosamente")
    else:
        print(f"El directorio temporal ya existe")
    
    # Create empty zip with just the directory
    print(f"Creando archivo zip del directorio temporal")
    shutil.make_archive(temp_dir, 'zip', temp_dir)
    print(f"Archivo zip creado exitosamente en: {temp_dir}.zip")
    
    # Delete the empty zip file
    
     

    # GENERA EL ARCHIVO DE REPORTE DE VALIDACION
    archivo_p = path3+"(0)-PARAMETROS_del_proceso--( "+ bb[0]       # Crea el archivo de parametros TXT
    #archivo_v = path3+"(1)-REPORTE_VALIDACION------( "+ bb[0] +" )" # Crea el archivo de errores TXT
    archivo_v = path3+"(1)-REPORTE_ERRORES------( "+ bb[0]  # Crea el archivo de errores TXT

    # Este nombre "(1)-REPORTE_VALIDACION-<>' cambia la final a "(1)-REPORTE_ERRORES-[ "+ bb[0] +" ]"

    archivo_v1= archivo_v # Guarda el nombre del file para borrar al final
    bb0 = bb[0]           # Idem al final

    archi0=open(archivo_p + ".txt","w")                           # Abre el archivo TXT de parametros
    archi1=open(archivo_v + ".txt","w")                           # Abre el archivo TXT de errores


    # In[20]:


    print(' (4/6) test......  ')


    # In[ ]:





    # In[21]:


    archi0.write('========================================================================'+"\n")
    archi0.write('CALyPER v1.1 - Procesador de Inventarios Forestales'+"\n")
    archi0.write('REPORTE 1    - PARAMETROS DEL PROCESO'+"\n")
    archi0.write(str(fecha) + "\n")                             # Escribe fecha
    archi0.write('Openfields - www.openfields.cl' + "\n")
    archi0.write('Mail : jcjerezt@openfields.cl' + "\n") 
    archi0.write('========================================================================'+"\n")
    archi0.write('------------------------------------------------------------------------------------------------------'+"\n")
    archi0.write('NOMBRE ARCHIVO DE PARCELAS : "' + arch_parcelas_zz + '"' + '\n')
    archi0.write('------------------------------------------------------------------------------------------------------'+"\n")

    archi1.write('========================================================================'+"\n")
    archi1.write('CALyPER v1.1 - Procesador de Inventarios Forestales'+"\n")
    archi1.write('REPORTE 2    - ERRORES DEL ARCHIVO DE PARCELAS DE TERRENO'+"\n")
    archi1.write(str(fecha) + "\n")                             # Escribe fecha
    archi1.write('Openfields - www.openfields.cl' + "\n")
    archi1.write('Mail : jcjerezt@openfields.cl' + "\n")
    archi1.write('========================================================================'+"\n")

    archi1.write('------------------------------------------------------------------------------------------------------'+"\n")
    archi1.write('NOMBRE ARCHIVO DE PARCELAS : "' + arch_parcelas_zz + '"' + '\n')
    archi1.write('------------------------------------------------------------------------------------------------------'\
                + "\n" + "\n")
    archi1.write('------------------------------------------------------------------------------------------------------'\
                + "\n")
    archi1.write('EL PROCESADOR DE INVENTARIOS NO PUEDE CORRER SI CUALQUIERA' + "\n")
    archi1.write('DE LAS SIGUIENTES VALIDACIONES ENTREGA UN MENSAJE ERROR.'   + "\n")
    archi1.write('------------------------------------------------------------------------------------------------------'\
                + "\n" + "\n")


    # In[22]:


    # (1) NOMBRE DEL ARCHIVO DE PARCELAS DE TERRENO
    arch_parcelas1 = path1+arch_parcelas0
    error_validac = 0     # (0) No hay errores de validacion que aborten el programa (1) Hay errores


    # In[23]:


    # CHEQUEA SI EXISTE LA HOJA [Inventario] Y SI EL FORMATO ES EXCEL
    try:
        df21 = pd.read_excel(arch_parcelas1,'Inventario')     
        archi1.write('(1)  OK - *** FORMATO DEL ARCHIVO DE PARCELAS *** : (' + arch_parcelas0 + ')'+"\n"+"\n")
        
    except Exception as e:
            archi1.write(f"(1) Error: {e} *** ")
            archi0.write("\n") 
            archi0.write('(1) ERROR - *** EXISTE UN PROBLEMA CON LA LECTURA DEL ARCHIVO EXCEL DE PARCELAS *** : '+ '\n')
            archi0.write('                "'+ arch_parcelas0 + '"' + '\n')
            
            archi0.write("                - Revise el archivo de validacion:" + "\n"+"\n") 
            archi0.write('            *** PROGRAMA ABORTADO ***' + '\n')
            archi0.close() 
            
            archi1.write("\n") 
            archi1.write('(1) ERROR - *** EXISTE UN PROBLEMA CON LA LECTURA DEL ARCHIVO EXCEL DE PARCELAS *** '+ '\n')
            archi1.write('                "' + arch_parcelas0 + '"' + "\n" + "\n")
            archi1.write("                LAS RAZONES PUEDEN SER:"  + "\n") 
            archi1.write("                1.- Existe el archivo pero no tiene formato Excel." + '\n') 
            archi1.write("                2.- El largo del nombre del archivo de parcelas tiene mas de 55 caracteres" + '\n')
            archi1.write("                3.- No existe la hoja [Inventario]." + '\n') 
            archi1.write("                4.- La hoja [Inventario] puede haber sido digitada con otro nombre."+ '\n'+'\n')  
            archi1.write('            *** PROGRAMA ABORTADO ***' + '\n')
            archi1.close() 
            directory_to_zip = path3
            output_filename = path3
            output_filename2 = path5
            os.remove(temp_dir + '.zip')
            shutil.rmtree(temp_dir)
            # Create the zip file
            shutil.make_archive(output_filename, 'zip', directory_to_zip)

            # Verificar si la ruta termina en '/' y eliminarlo
            if output_filename.endswith('/'):
                output_filename = output_filename[:-1]

            if output_filename2.endswith('/'):
                output_filename2 = output_filename2[:-1]

            print(output_filename2)    
            shutil.copy(output_filename+'.zip', output_filename2+'_SV_.zip')
            sys.exit('\n'+'        *** PROGRAMA ABORTADO POR PROBLEMAS EN EL ARCHIVO DE PARCELAS (1) ***') 


    # In[24]:


    # CHEQUEA SI LA HOJA [Inventario] DEL ARCHIVO DE PARCELAS TIENE LINEAS EN BLANCO
    f1=len(df21)
    f2=len(df21.dropna(how='all'))
    f0=abs(f1-f2)
    if( f1 != f2 ): 
        archi1.write('(3) ERROR - *** EL ARCHIVO CON LAS PARCELAS (Hoja:[Inventario]) TIENE '+ str(f0)+\
                        ' LINEA(S) EN BLANCO *** : ' +"\n")
        archi1.write('                - Revise y elimine la(s) linea(s) en blanco ***' + '\n'+ '\n')
        archi1.write('             *** PROGRAMA ABORTADO ***' + '\n')
        
        archi0.close()
        archi1.close()
        directory_to_zip = path3
        output_filename = path3
        output_filename2 = path5

        # Create the zip file
        os.remove(temp_dir + '.zip')
        shutil.rmtree(temp_dir)
        shutil.make_archive(output_filename, 'zip', directory_to_zip)

        # Verificar si la ruta termina en '/' y eliminarlo
        if output_filename.endswith('/'):
            output_filename = output_filename[:-1]

        if output_filename2.endswith('/'):
            output_filename2 = output_filename2[:-1]

            
        shutil.copy(output_filename+'.zip', output_filename2+'_SV_.zip') 
        sys.exit('       *** PROGRAMA ABORTADO POR EXISTENCIA DE LINEAS EN BLANCO EN LA PLANILLA DE PARCELAS (3) ***') 


    # In[25]:


    # (2) (3) CHEQUEA QUE EL ARCHIVO DE PARCELAS TENGA LAS HOJAS EXCEL Y COLUMNAS CORRECTAS  xxx
    wb = load_workbook(arch_parcelas1,data_only=True)

    #check_hojas = ["Inventario","General","Modelo Altura","Validacion","Esquema Trozado","Modelo Ahusamiento","LEER"]
    check_hojas = ["Inventario","General","Modelo Altura","Validacion","Esquema Trozado","Modelo Ahusamiento"]
    lista_hojas = (wb.sheetnames)
    check_inventario = ['N-Inv','Fecha-Inv','Predio','Id-Predio','Rodal','Spp','Apla','Edad INV',
                        'Sup-Parc','Parcela','N-Arbol','DAP','Ht','Hpoda','Marca',
                        'C1','h1-C1','C2','h2-C2','C3','h3-C3','C4','h4-C4','C5',
                        'Sanidad','Team','SLOPE','EXPO','UTM-N','UTM-E','DATA1','DATA2','DATA3','DATA4','DATA5']
    lista_inventario = list()
    hojas_no = list()
    inventario_no = list()

    for i in check_hojas:
        if i not in lista_hojas:
            hojas_no.append(i)
    if hojas_no:
        error_validac=1
        archi1.write("(24) ERROR - *** PROBLEMA EN EL NOMBRE DE LAS HOJAS DE LA PLANILLA DE PARCELAS *** " + "\n")
        archi1.write("                (La planilla Excel no tiene todas las hojas requeridas)." + "\n")
        archi1.write("                - Utilice la planilla modelo de parcelas." + "\n")
        archi1.write("                - Hoja(s) no encontrada(s) o con otro(s) nombre(s): "+"\n" )
        archi1.write("                ===>" + str(hojas_no) + "\n"+"\n")
    else:
        archi1.write("(24) OK - *** VALIDACION DE LAS HOJAS DE LA PLANILLA DE PARCELAS *** " + "\n"+"\n")
                    
    try:
        hoja = wb["Inventario"]
    except:
        archi1.write("- No existe la hoja Inventario" + "\n")
        exit()
    
    for i in range(1,len(check_inventario)+1):
        rotulo = hoja.cell(row = 1, column = i).value
        lista_inventario.append(rotulo)

    for i in range(len(lista_inventario)):
        if lista_inventario[i] != check_inventario[i]:
            inventario_no.append(check_inventario[i])
                
    if inventario_no:
        error_validac=1   # (0) No hay errores de validacion que aborten el programa (1) Hay errores
        archi1.write("(25) ERROR - *** PROBLEMA CON LOS NOMBRES DE LAS COLUMNAS DE LA HOJA [Inventario] *** " + "\n")
        archi1.write("                - La hoja [Inventarios] no tiene todas las columnas requeridas." + "\n")
        archi1.write("                - Utilice la planilla modelo de parcelas." + "\n")
        archi1.write("                - Revisar la(s) columna(s) : " + "\n")
        archi1.write("                ===>"+ str(inventario_no) + "\n"+"\n")
        archi0.close()
        archi1.close()
    else:
        archi1.write("(25) OK - *** VALIDACION DE LOS NOMBRES DE LAS COLUMNA(S) DE LA HOJA [Inventario] *** "+"\n"+"\n")
    wb.close()


    # In[26]:


    # CHEQUEA SI EXISTE UN DAP CON ALGUN VALOR = 0
    n_DAP = df21[df21.DAP == 0].copy()    # Determina si existen DAPs con valores = 0

    if len(n_DAP) > 0:
        archi1.write('(2) ERROR - *** Existen ' + str(len(n_DAP)) + ' arboles con valores de DAP = 0' + '\n')
        archi1.write('           - Filtre la columna DAP y corrija' + '\n'+ '\n')
        archi1.write('             *** PROGRAMA ABORTADO ***' + '\n')
        
        archi0.close()
        archi1.close()
        directory_to_zip = path3
        output_filename = path3
        output_filename2 = path5

        # Create the zip file
        shutil.make_archive(output_filename, 'zip', directory_to_zip)

        # Verificar si la ruta termina en '/' y eliminarlo
        if output_filename.endswith('/'):
            output_filename = output_filename[:-1]

        if output_filename2.endswith('/'):
            output_filename2 = output_filename2[:-1]
        os.remove(temp_dir + '.zip')
        shutil.rmtree(temp_dir)
         
        shutil.copy(output_filename+'.zip', output_filename2+'_SV_.zip') 
        sys.exit('       *** PROGRAMA ABORTADO POR VALORES DE DAPs = 0 (2) ***') 


    # In[27]:


    # (4) CALCULA EL Nª DE REGISTROS REALES Y LOS NULOS

    df21['Ht'] = df21['Ht'].fillna(0)
    df21  = df21.mask(df21 == ' ') # Reemplaza chars con un solo blanco por nulos

    df21.iteritems=df21.items
    n_reg = pd.DataFrame(columns=['columna','registros'])

    for (columnName, columnData) in df21.iteritems(): 
        #print('Colunm Name : ', columnName) # - codigo ok
        #print(columnName)   # Imprime nombres de columnas Codigo ok
        #print('Column Contents : ', columnData.values) # # Imprime datos de cada columna horizontalmente- Codigo ok

    # (1) nombre columna
    # (2) si la columna tiene nulos o no (True-False)
    # (3) n° registros nulos
    # (4) n° registros totales

    #   (1)                  (2)                                   (3)                              (4)
    #   print(columnName,':',df21[columnName].isnull().values.any(),df21[columnName].isnull().sum(),len(df21[columnName])) 
    # Resta los reg totales de cada columna menos los reg nulos
        n_reg.loc[len(n_reg)] = [columnName,len(df21[columnName])-df21[columnName].isnull().sum()]

    #Despliega los registros 0-16 y 28-30 del df n_reg
    # n_reg="labels de columnas" y "n° registros" de cada columna)
    n_reg2=   pd.concat([n_reg.iloc[0:16],   n_reg.iloc[28:30]  ], axis=0)

    n_reg1=n_reg2

    #n_reg2=n_reg2.style.hide_index() # No muestra el indice

    # Saca los valores unicos de las columnas de una planilla Excel----------
    n_reg1=list(n_reg1['registros'].unique()) 

    # Remueve el valor cero, solo si existe----------------------------------
    cero=0
    if cero in n_reg1:
        n_reg1.remove(0)

    # Consulta si hay diferencias entre las columnas de 1-15-------------------------------------
        
    # Evalua si hay incosistencias del n° de registros del archivo de parcelas-------------------

    if len(n_reg1) == 1: # Esta linea indica que no hay diferencias entre el numero de registros
        archi1.write('(26) OK - *** VALIDACION DEL NUMERO DE REGISTROS *** ' +"\n")
        archi1.write('             - No hay inconsistencias en el numero de registros.' +"\n")
        archi1.write('             - Numero de arboles medidos:' + str(n_reg1) +"\n"+"\n")
    else:
        error_validac=1   # (0) No hay errores de validacion que aborten el programa (1) Hay errores
        archi1.write('(26) ERROR - *** INCONSISTENCIA EN EL NUMERO DE REGISTROS *** ' +"\n")
        archi1.write('                - Todas columnas validadas deben tener el mismo largo de registros.'+"\n")
        archi1.write('                  (Excepto para las coordenadas UTM)'+"\n")
        archi1.write('                - Ningun registro de las siguientes columnas validadas puede tener datos en blanco.'+"\n")
        archi1.write('                - Revise si hay datos en blanco en la columna(s) con menor(es) numero(s) de registros.'\
                    +"\n"+'                  o revise el final del archivo de parcelas por si existen'+\
                    ' valores que estan demas.'+"\n"+"\n")
    #    archi1.write('<#Col>     <VARIABLE> <N° Registros>'+"\n")
        archi1.write('<#Col>     <VARIABLE> <N° Registros> <Diferencia>'+"\n")
        n_reg2['blanco']  = '--->'  # Agrega la columna 'blanco' al df n_reg2
        n_reg2['blanco1'] = '--'
        n_reg2['Dife']    = f1 - n_reg2['registros'] 
            
    #    tt=n_reg2.style.hide_index() 
    #    tt=n_reg2.loc[:, ['blanco','columna','registros']] # Nombres de columnas
        tt=n_reg2.loc[:, ['blanco','columna','registros','blanco1','Dife']] # Nombres de columnas
        archi1.write(str(tt).split("\n",1)[1] + '\n'+"\n") # Elimina el despliegue de los headers del df
    #    archi1.write(str(tt) + '\n'+"\n")                 # Despliega los headers del df
    
    #    tt=n_reg2.style.hide_index()


    # In[28]:


    print('paso el error')


    # In[29]:


    # (5) CHEQUEA QUE LA HOJA [Inventario] DEL ARCHIVO DE PARCELAS NO TENGA MAS DE 35 COLUMNAS
    ## dd21
    #df21 = df21.replace({np.nan: None}) # Reemplaza NaN por none

    matriz=df21.shape
    if matriz[1] > 35:
        error_validac=1   # (0) No hay errores de validacion que aborten el programa (1) Hay errores
        archi1.write('(27) ERROR - *** LA HOJA [Inventario] DEL ARCHIVO DE PARCELAS TIENE MAS DE 35 COLUMNAS ***' +"\n")
        archi1.write('                - Elimine las columnas restantes o utilice la planilla modelo de Parcelas.' + "\n" + "\n")
    else: # k_fecha=0
        archi1.write('(27) OK - *** LA HOJA [Inventario] DEL ARCHIVO DE PARCELAS TIENE 35 COLUMNAS ***' + "\n" + "\n")


    # In[30]:


    # (6) VALIDA QUE PARA LA COLUMNA FECHA TODOS LOS DATOS TENGAN FORMATO FECHA
    #from pandas.api.types import is_datetime64_any_dtype as is_datetime

    try:
        
        from pandas.api.types import is_datetime64_any_dtype as is_datetime

        df21['Fecha-Inv'] = pd.to_datetime(df21['Fecha-Inv'])

    except:
    #        error_validac=1   # (0) Hay errores de validacion que abortan el programa (1)
            archi1.write('(28) ERROR - *** LA COLUMNA [Fecha-Inv] TIENE AL MENOS UN DATO SIN FORMATO FECHA (4) ***' +"\n")
            archi1.write('                - Esta columna no puede tener datos alfabeticos, numericos o blancos.' + "\n")
            archi1.write('                - Este error tambien se genera cuando la fecha no es logica, por ejemplo' + "\n")
            archi1.write('                  dias o meses no existentes.' + "\n")
            archi1.write('                - Filtre la columna en excel y revise.' + "\n")
            archi1.write('                - Si no puede solucionar el problema copie las parcelas a la planilla modelo.' +
                        "\n"+ "\n")
            archi0.close()
            archi1.close()
            directory_to_zip = path3
            output_filename = path3
            output_filename2 = path5

            # Create the zip file
            shutil.make_archive(output_filename, 'zip', directory_to_zip)

            # Verificar si la ruta termina en '/' y eliminarlo
            if output_filename.endswith('/'):
                output_filename = output_filename[:-1]

            if output_filename2.endswith('/'):
                output_filename2 = output_filename2[:-1]

            os.remove(temp_dir + '.zip')
            shutil.rmtree(temp_dir)    
            shutil.copy(output_filename+'.zip', output_filename2+'_SV_.zip')
            sys.exit('       *** PROGRAMA ABORTADO - *** LA COLUMNA [Fecha-Inv] TIENE AL MENOS UN DATO SIN FORMATO FECHA ***') 

    archi1.write('(28) OK - *** FORMATO CORRECTO DE LA COLUMNA [Fecha-Inv] ***' + "\n" + "\n")
        


    # In[31]:


    # (7) VALIDA QUE LAS COLUMNAS NUMERICAS NO TENGAN DATOS ALFANUMERICOS
    # Genera un df con las columnas 7-24 y 29-30 de las parcelas
    df_num=pd.concat([df21.iloc[:,6:24],df21.iloc[:,28:30]], axis=1)

    # Determina si hay characters en las cols 7-24 y 29-30 
    nn = df_num.dtypes[df_num.dtypes == "object"].index

    # Si k= 0 no hay columnas character
    k=0 

    if len(nn) > 0: # Significa que hay columnas character
        k=2
        error_validac=1

    # Labels a colocar en reporte de errores
    linea7b='                ===> Columna G (Apla)'
    linea8b='                ===> Columna H (Edad INV)'
    linea9b='                ===> Columna I (Sup-Parc)'
    linea10b='                ===> Columna J (Parcela)'
    linea11b='                ===> Columna K (N-Arbol)'
    linea12b='                ===> Columna L (DAP)'
    linea13b='                ===> Columna M (Ht)'
    linea14b='                ===> Columna N (Hpoda)'
    linea15b='                ===> Columna O (Marca) (El valor solo puede ser 0 o 1)'
    linea16b='                ===> Columna P (C1)'
    linea17b='                ===> Columna Q (h1-C1)'
    linea18b='                ===> Columna R (C2)'
    linea19b='                ===> Columna S (h2-C2)'
    linea20b='                ===> Columna T (C3)'
    linea21b='                ===> Columna U (h3-C3)'
    linea22b='                ===> Columna V (C4)'
    linea23b='                ===> Columna W (h4-C4)'
    linea24b='                ===> Columna X (C5)'
    linea29b='                ===> Columna AC (UTM-N)'
    linea30b='                ===> Columna AD (UTM-E)'
    
    if (k == 2) :
        error_validac=1   # Hay errores de validacion que abortan el programa
        archi1.write('(29) ERROR - *** HAY COLUMNAS NUMERICAS CON VALORES NO NUMERICOS ***' +"\n")
        archi1.write('                - Las siguientes columnas son numericas pero tienen 1 o mas registros alfabeticos.'+"\n")
        archi1.write('                - Revisar y corregir los valores mal digitados en:'+"\n"+"\n")
    else: # k=0
        archi1.write('(29) OK - *** NO HAY COLUMNAS NUMERICAS CON VALORES NO NUMERICOS ***' +"\n"+"\n")

    i=1

    # Consulta si una columna numerica tiene un datos alfanumericos
    for tipo in df21.dtypes: 
        if   (i == 7)  & (tipo == 'object') : archi1.write(linea7b+"\n")
        elif (i == 8)  & (tipo == 'object') : archi1.write(linea8b+"\n")
        elif (i == 9)  & (tipo == 'object') : archi1.write(linea9b+"\n")
        elif (i == 10) & (tipo == 'object') : archi1.write(linea10b+"\n")
        elif (i == 11) & (tipo == 'object') : archi1.write(linea11b+"\n")
        elif (i == 12) & (tipo == 'object') : archi1.write(linea12b+"\n")
        elif (i == 13) & (tipo == 'object') : archi1.write(linea13b+"\n")
        elif (i == 14) & (tipo == 'object') : archi1.write(linea14b+"\n")
        elif (i == 15) & (tipo == 'object') : archi1.write(linea15b+"\n")
        elif (i == 16) & (tipo == 'object') : archi1.write(linea16b+"\n")
        elif (i == 17) & (tipo == 'object') : archi1.write(linea17b+"\n")
        elif (i == 18) & (tipo == 'object') : archi1.write(linea18b+"\n")
        elif (i == 19) & (tipo == 'object') : archi1.write(linea19b+"\n")
        elif (i == 20) & (tipo == 'object') : archi1.write(linea20b+"\n")
        elif (i == 21) & (tipo == 'object') : archi1.write(linea21b+"\n")
        elif (i == 22) & (tipo == 'object') : archi1.write(linea22b+"\n")
        elif (i == 23) & (tipo == 'object') : archi1.write(linea23b+"\n")
        elif (i == 24) & (tipo == 'object') : archi1.write(linea24b+"\n")
        elif (i == 29) & (tipo == 'object') : archi1.write(linea29b+"\n")
        elif (i == 30) & (tipo == 'object') : archi1.write(linea30b+"\n")

        i=i+1
        
    #SI EXISTE ALGUN ERROR DE VALIDACION (error_validac == 1) EL PROGRAMA SE DETIENE
    if error_validac == 1:
        archi1.write("\n")
        archi1.write('*******************************************************************' + "\n")
        archi1.write('******************** EXISTEN ERRORES DE DATOS *********************' + "\n")
        archi1.write('*******************************************************************' + "\n")
        archi1.write("    - No se puede continuar con el proceso."+"\n"+"\n")
        archi1.write("    - Revise este reporte y corrija los errores detectados."+"\n"+"\n")
        archi1.write('*******************************************************************' + "\n")
        archi1.write('************************ PROGRAMA ABORTADO ************************' + '\n')
        archi1.write('*******************************************************************' + "\n")
        archi1.close()
        
        
        archi0.write('*** ERROR DE VALIDACION ***' + "\n")
        archi0.write('(No se genero la informacion de parametros).'+ "\n") 
        archi0.close() # Cierra archivo de parametros
        
        directory_to_zip = path3
        output_filename = path3
        output_filename2 = path5

        # Create the zip file
        print(output_filename)
        print(directory_to_zip)
        
        shutil.make_archive(output_filename, 'zip', directory_to_zip)

        # Verificar si la ruta termina en '/' y eliminarlo
        if output_filename.endswith('/'):
            output_filename = output_filename[:-1]

        if output_filename2.endswith('/'):
            output_filename2 = output_filename2[:-1]

        print(output_filename2)
        os.remove(temp_dir + '.zip')
        shutil.rmtree(temp_dir)    
        shutil.copy(output_filename+'.zip', output_filename2+'_SV_.zip')
        sys.exit("\n"+'       *** PROGRAMA ABORTADO *** - REVISE EL ARCHIVO DE ERRORES' )


    # In[ ]:





    # In[32]:


    ##########################################################################################################
    # CORRE SECUENCIA DE PROGRAMAS Validac - Regres - Estadif - Graficos
    ##########################################################################################################


    # In[33]:


    #-----------------------------------------------------------------------------
    # CALIPER_Validac_v01-VALIDACION DE LAS PARCELAS DE INVENTARIO - PROG1 - PP1
    #-----------------------------------------------------------------------------
    ahora = datetime.now()
    tt = ahora.strftime("%d-%m-%y %H:%M:%S")
    print(' (2/6) Validacion de datos 2                  ' + str(tt) ) 
    #------------------------------------------------------------------------------


    # In[ ]:


    # ------------------------------------------------------------------------------
    # CALIPER1-VALIDACION DE LAS PARCELAS DE INVENTARIO - Prog-2
    #------------------------------------------------------------------------------
    # ARCHIVOS DEL PROGRAMA
    # Archivo de Entrada
    # (1) 'Plot_La Arena-Nitens-1787-Original.xlsx' : Ejemplo archivo original de las parcelas de inventarios.

    # arch_parcelas0 : Nombre interno del archivo de parcelas
    # arch_parcelas1 : Nombre interno del archivo de parcelas

    # Archivos de Paso
    # (2) 'zz-paso1.csv'  : Solo la hoja "Inventario" deL archivo anterior convertida a csv.
    # (3) 'zz-paso1.xlsx' : Archivo anterior convertido a xlsx pero con los blancos reemplazados por cero.
    # (4) 'zz-paso2.xlsx' : Archivo original en que se borra la hoja "Inventario" original y se le agrega el
    #                       archivo 'zz-paso1.xlsx' que tiene la nueva hoja de "Inventario" rellena con ceros.
    #                       Este archivo aun no se valida.

    # Archivos de Salida
    # 'Plot_La Arena-Nitens-1787-Original-validado.xlsx' : Ejemplo: Archivo original de las parcelas de inventarios 
    #                                                      con la hoja"Inventario" validada.
    # 'Plot_La Arena-Nitens-1787-Original.csv' : Ejemplo:Hoja "Inventario" validada del archivo Excel anterior 
    #                                            en formato csv, el cual se utiliza para ajustar los modelos de DAP-H.  

    # ACCIONES DEL PROGRAMA
    # (1) Reemplaza las "-" por cero.
    # (2) Reemplaza los blancos por "_" en los nonres de predios.
    # (3) Convierte algunas columnas a formatos enteros, reales y string.
    # (4) Genera las claves a nivel de rodal y a nivel de parcela.
    # (5) Genera las claves a nivel de rodal y a nivel de parcela.
    # (6) Genera las claves a nivel de rodal y a nivel de parcela.
    # (7) Lee los parametros de la planilla Excel para cada hoja.
    # (8) Realiza una validacion por rangos.


    # Funcion para determinar que tipo de valor es una celda Excel 
    def valor(x):
        if   type(x) == str  :  q=1
        elif type(x) == int  :  q=2
        elif type(x) == float:  q=2
        elif       x == None :  q=3
        
        return q

    #------------------------------------------------------------------------
    # ARCHIVO DE ENTRADA (Enlazado a Caliper0_Main-vxx)
    arch_parcelas1=arch_parcelas0 # Procesa con el archivo ya leido en el Prog anterior CALIPER0_MAIN

    # EVALUA EL DSC DE LOS MODELO DE AHUSAMIENTO PARA DISTINTOS VALORES DE DAP Y H

    def modelo_ahusa(b1,b2,b3,b4,b5,b6,b7,b8,dap,h,id_modelo): # Bruce y Schumacher
    # El modelo se evalua a la altura del DAP (1.3 metros)
        if id_modelo==1:
            x=(h-1.3)/(h-1.3)
            y=b1*x**1.5 + b2*(x**1.5-x**3)*dap + b3*(x**1.5-x**3)*h + b4*(x**1.5-x**32)*h*dap\
            + b5*(x**1.5-x**32)*h**0.5 + b6*(x**1.5-x**40)*h**2
            return dap*y**0.5
        
        if id_modelo==2:    # Kozac
            h02=h*0.2
            x=(1-(1.3/h)**0.5)/(1-(h*0.2/h)**0.5)
            z=1.3/h 
            
            y=b1+b2*math.log(dap)+b3*dap+b4*math.log(x)*(z**2)+b5*math.log(x)*math.log(z+0.001)\
            +b6*math.log(x)*(z**0.5)+b7*math.log(x)*(math.exp(1)**z)+b8*math.log(x)*(dap/h)          
            
            return math.exp(y)

        if id_modelo==3:               # Modelo 1
            x=(h-1.3)/(h-1.3)
            suma_b= b1+b2+b3+b4
            if suma_b == 0 : x=0 ; b1=1 ; b2=1 ; b3=1 ; b4=1
            y=x / (b1 + b2*x + b3*x**2 + b4*x**3)
            return dap*y**0.5


    def borra0(): # Borra estos archivos de paso
    #    os.remove(path3+'zz-paso1.xlsx')
        os.remove(path3+'zz-paso2.xlsx')
    #    os.remove(path3+'zz-paso1.csv') 
        
    def borra1(): # Borra estos archivos
        os.remove(path3+'Coeficientes.txt')
        os.remove(path3+'Esquema_Trozado.txt')
    #    os.remove(path3+'Parcelas_Input_Modelo_H.txt')

    def calidades(): # Valida Calidades
    #    df21a= df21.fillna(0)
        df_v = pd.concat([df22.iloc[:,41:42],df22.iloc[:,9:13],df22.iloc[:,15:24]], axis=1)

        # Valida: si hay alturas negativas
        df71 = df_v[( (df_v['h1-C1']< 0) | 
                    (df_v['h2-C2']< 0) | 
                    (df_v['h3-C3']< 0) | 
                    (df_v['h4-C4']< 0) )].copy()

        # Valida: si hay calidades fuera de rango
        df72 = df_v[( (df_v.C1<=0) | (df_v.C1 >9) |
                    (df_v.C2 <0) | (df_v.C2 >9) |
                    (df_v.C3 <0) | (df_v.C3 >9) |
                    (df_v.C4 <0) | (df_v.C4 >9) |
                    (df_v.C5 <0) | (df_v.C5 >9)  ) ].copy()

        # Valida: si hay alturas > 0 pero sin calidad
        df73 = df_v[ (df_v['h1-C1']> 0) & (df_v.C2<= 0) ].copy()
        df74 = df_v[ (df_v['h2-C2']> 0) & (df_v.C3<= 0) ].copy()
        df75 = df_v[ (df_v['h3-C3']> 0) & (df_v.C4<= 0) ].copy()
        df76 = df_v[ (df_v['h4-C4']> 0) & (df_v.C5<= 0) ].copy()

        # Valida: si hay alturas <0 0 pero con calidad
        df77 = df_v[ (df_v['h1-C1']<= 0) & (df_v.C2> 0) ].copy()
        df78 = df_v[ (df_v['h2-C2']<= 0) & (df_v.C3> 0) ].copy()
        df79 = df_v[ (df_v['h3-C3']<= 0) & (df_v.C4> 0) ].copy()
        df80 = df_v[ (df_v['h4-C4']<= 0) & (df_v.C5> 0) ].copy()

        # Valida: si hay alturas decrecientes
        df81 = df_v[ (df_v['h1-C1']>0) & (df_v['h2-C2']>0) & (df_v['h1-C1']>=(df_v['h2-C2'] ) )].copy()
        df82 = df_v[ (df_v['h2-C2']>0) & (df_v['h3-C3']>0) & (df_v['h2-C2']>=(df_v['h3-C3'] ) )].copy()
        df83 = df_v[ (df_v['h3-C3']>0) & (df_v['h4-C4']>0) & (df_v['h3-C3']>=(df_v['h4-C4'] ) )].copy()

        if len(df71) > 0 : df71['Error'] = 'Altura negativa'
        if len(df72) > 0 : df72['Error'] = 'Calidad fuera de Rango'  
        if len(df73) > 0 : df73['Error'] = 'Falta C2'
        if len(df74) > 0 : df74['Error'] = 'Falta C3'
        if len(df75) > 0 : df75['Error'] = 'Falta C4'
        if len(df76) > 0 : df76['Error'] = 'Falta C5'    
        if len(df77) > 0 : df77['Error'] = 'Falta h1'
        if len(df78) > 0 : df78['Error'] = 'Falta h2'
        if len(df79) > 0 : df79['Error'] = 'Falta h3'
        if len(df80) > 0 : df80['Error'] = 'Falta h4'

        if len(df81) > 0 : df81['Error'] = 'h1 > h2'     
        if len(df82) > 0 : df82['Error'] = 'h2 > h3'
        if len(df83) > 0 : df83['Error'] = 'h3 > h4'

        zz = pd.concat([df71,df72,df73,df74,df75,df76,df77,df78,df79,df80,df81,df82,df83,
                        ],ignore_index=True)
        
        zz = zz.sort_values(['Clave_Rodal','N-Arbol'],ascending = [True,True])
        
        cali_num = len(zz)
        
        zz.to_excel(path3+'zz.xlsx','Validacion Calidades', index=False, header=True)
        
    #    from openpyxl import load_workbook

        wb = openpyxl.load_workbook(path3+'zz.xlsx')
        ws1 = wb['Validacion Calidades']
        ws1.sheet_view.zoomScale = 80 # Setea zoom 
        ws1.freeze_panes = ws1['A2']

        ws1.column_dimensions['A'].width = 50
        ws1.column_dimensions['O'].width = 20

        for col in ws1.columns:
            for cell in col:
                cell.alignment = Alignment(horizontal='center')
                
        formato1 = Font(bold=True, italic=False, color='000000')    # rojo: '000000'
        formato2 = PatternFill(start_color='FFFF66', fill_type = 'solid')
        
        for fila1 in ws1["1:1"]:
            fila1.font = formato1
            fila1.fill = formato2
        
        os.remove(path3 + 'zz.xlsx' )
        
        if cali_num>0: label='Error'
        else: label='Ok'
        
        wb.save(filename=path3+'(2)-Validacion_Calidades_' + label + '----( ' + bb[0] + '.xlsx')
        wb.close()
        return cali_num

    df22 = df21.fillna(0)                                                  # Reemplaza los blancos por cero

    # FORMATEA EL ARHIVO DE ENTRADA CON LAS PARCELAS DE INVENTARIOS
    df22['Marca'] = [ 0 if x=='-' else x for x in df22['Marca']]  # Reemplaza las "-" por cero
    #df['H_100']=df['Ht']
    df22['Ht']=df22['Ht'].astype(float)
    df22['Hpoda']=df22['Hpoda'].astype(float)
    df22['C1']=df22['C1'].astype(int)
    df22['C2']=df22['C2'].astype(int)
    df22['C3']=df22['C3'].astype(int)
    df22['C4']=df22['C4'].astype(int)
    df22['C5']=df22['C5'].astype(int)

    #df22['h1-C1']=df22['h1-C1'].astype(float)
    #df22['h2-C2']=df22['h2-C2'].astype(float)
    #df22['h3-C3']=df22['h3-C3'].astype(float)
    #df22['h4-C4']=df22['h4-C4'].astype(float)
    #df22['Sanidad']=df22['Sanidad'].astype(int)
    #df22['Team']=df22['Team'].astype(int)
    df22['Marca']=df22['Marca'].astype(int)
    df22['Predio'] = df22['Predio'].replace(' ', '_', regex=True) # Reemplaza los blancos por "_" en predios

    df22['Id_Predio']=df22['Id-Predio']
    df22['N_Inv']=df22['N-Inv']
    df22['Edad_INV']=df22['Edad INV']
    df22['Fecha_Inv']=df22['Fecha-Inv']
    df22['UTM_N']=df22['UTM-N']
    df22['UTM_E']=df22['UTM-E']

    # Genera las claves a nivel de rodal y a nivel de parcela
    # CONAF - Esta es la clave original, pero con multi-spp se movio la spp al final
    df22['Clave_Rodal']=df22['Predio'].astype(str)+'-'+df22['Id-Predio'].astype(str)+'-'+  \
                        df22['Rodal'].astype(str)+'-'+df22['Apla'].astype(str)+'-'+  \
                        df22['Edad INV'].astype(str) + '-' + df22['Spp'].astype(str)

    df22['Clave_Rodal1']=df22['Predio'].astype(str)+'-'+df22['Id-Predio'].astype(str)+'-'+  \
                        df22['Rodal'].astype(str)+'-'+df22['Apla'].astype(str)+'-'+  \
                        df22['Edad INV'].astype(str)

    df22['Clave_Parcela']  = df22['Clave_Rodal']  + '-P' + df22['Parcela'].astype(str)+'-'+df22['Spp'].astype(str)

    df22['Clave_Parcela2'] = df22['Clave_Rodal1'] + '-P' + df22['Parcela'].astype(str)

    df22['Clave_Parcela1']= df22['Clave_Rodal']+'-P'+df22['Parcela'].astype(str)+'-'+df22['Spp'].astype(str)+ \
                            df22['N-Arbol'].astype(str)

    df22['Fact']  = 10000/df22['Sup-Parc'] # Factor de densidad
    df22['Fact1'] = 10000/df22['Sup-Parc'] # Factor de densidad con numero de varetas

    # mt1 - df con los factores de expansion (arboles y varetas) a nivel de ARBOl (todos los registros)
    mt1 = df22.groupby(['Clave_Parcela1','Clave_Parcela']).agg({'Fact1':['mean'],'Fact':['sum']}).reset_index()
    mt1 = mt1.droplevel(axis=1, level=1).reset_index()

    # mt2 - df con los factores de expansion y rumero de varetas/arbol a nivel de PARCELA
    mt2 = mt1.groupby(['Clave_Parcela']).agg({'Fact1':['sum'],'Fact':['sum']}).reset_index()
    mt2 = mt2.droplevel(axis=1, level=1).reset_index()
    mt2['Varas'] = mt2['Fact']/mt2['Fact1']

    # Calcula el numero unico de registros de las siguientes variables----> CONAF-SPP
    n_parc = len( df22.Clave_Parcela.unique() )   # n° parcelas
    n_parc1= len( df22.Clave_Parcela2.unique() )   # n° parcelas para multi-spp
    n_rod  = len( df22.Clave_Rodal.unique() )     # n° rodales
    n_rod1 = len( df22.Clave_Rodal1.unique() )     # n° rodales para multi-spp

    n_pred = len( df22.Predio.unique() )          # n° predios

    n_id   = len( df22.Id_Predio.unique()   )     # n° id-predios
    n_inv  = len( df22.N_Inv.unique()   )         # n° inventarios
    n_spp  = len( df22.Spp.unique()   )           # n° spp
    n_utm_x= len( df22.UTM_N.unique()   )         # n° UTM-x
    n_utm_y= len( df22.UTM_E.unique()   )         # n° UTM-y
    n_arb  = len( df21['Spp'] )                   # n° arboles
    #---------------------------------------------------------
    miles_translator = str.maketrans(",.", ",.") 
    n1 = f"{n_arb :,}".translate(miles_translator)
    n2 = f"{n_parc1:,}".translate(miles_translator)
    n3 = f"{n_rod1 :,}".translate(miles_translator)
    n4 = f"{n_pred:,}".translate(miles_translator)
    #---------------------------------------------------------
    # Imprime por pantalla los datos resumenes de las parcela
    print('        Nº de arboles : '+ str(n1) )
    print('        Nº de parcelas: '+ str(n2) )
    print('        Nº de rodales : '+ str(n3) )
    print('        Nº de predios : '+ str(n4) )
    #---------------------------------------------------------

    dif_arb= len(df22) - len( df22.Clave_Parcela1.unique() ) # Calcula si existen arboles repetidos en un parcela

    n_fecha = len( df22.Fecha_Inv.unique() )      # n° de edades

    if sum( df22.Apla )==0: # n° años de plantacion 
        n_apla =0
    else:
        n_apla = len( df22.Apla.unique() )

    if sum( df22.Edad_INV )==0: # n° de edades
        n_edad =0
    else:
        n_edad  = len( df22.Edad_INV.unique() )       

    n_marca = len( df22.Marca.unique() )          # n° de marcas de raleo o poda

    df22['Clave_sup']=df22['Clave_Parcela']+'-'+df22['Sup-Parc'].astype(str)
    df22['Clave_dia']=df22['Clave_Parcela']+'-'+df22['Fecha_Inv'].astype(str)

    m2_parc=len( df22.Clave_sup.unique()   ) 
    n_dias =len( df22.Clave_dia.unique()   )

    max(df21['Sup-Parc'])
    min(df21['Sup-Parc'])

    cierre0=0  # Fecha de la toma de la parcela
    cierre1=0  # Superficie de las parcelas 
    cierre2=0  # N° Rodales
    cierre3=0  # Validacion de Marca de raleos
    cierre4=0  # Validacion de Calides de la primera troza
    cierre5=0  # Chequea si hay arboles sin altura lo que no permite estimar el modelo de H

    if n_dias  != n_parc : cierre0=1    # Detecta si hay parcelas con mas de 1 fecha
    if m2_parc != n_parc : cierre1=1    # Detecta si hay problemas con las superficies de las parcelas  
    
    #-------------------------------------------------------------------------------------------
    # CHEQUEA SI HAY RODALES SIN DATOS DE ALTURA ( <= de 1 par de altura el programa aborta)
    #-------------------------------------------------------------------------------------------
    k1 = df22                  # df22: Tiene la clave de rodal
    k2 = k1[k1.Ht>0].copy()    # Copia a k2 los Rodales con Ht>0
    kk2= k1[k1.Ht == 0].copy() # Copia a k2 los Rodales con Ht=0
    kk3= len(kk2)              # N° de arboles con Ht=0

    k3 = k2.groupby('Clave_Rodal').agg({'Ht':['count']}).reset_index() # genera df con el n° de pares DAP-H
    k4 = k3[k3[('Ht','count')]<=1].copy() # calcula si hay rodales con un solo par de datos 

    n_stand1 = len(k1.Clave_Rodal.unique()) # N° rodales totales
    n_stand2 = len(k2.Clave_Rodal.unique()) # N° rodales con Ht > 0
    n_stand3 = len(k4.Clave_Rodal.unique()) # N° rodales con un solo par de datos

    # n_stand1 menos n_stand2 = 0 y n_stand3 = 0)
    dif= n_stand1 - n_stand2

    #if dif != 0 or n_stand3 != 0: cierre5=1

    # PEGA LA HOJA INVENTARIO LLENA DE CEROS A EL ARCHIVO ORIGINAL DE PARCELAS
    planilla = openpyxl.load_workbook(path1+arch_parcelas1,read_only=False) # Lee archivo original de las parc de inventarios.
    # ws = wb.create_sheet(title='testSheet')  # Ejemplo de crear hoja

    planilla.remove(planilla['Inventario'])             # Borra la hoja "Inventario"
    planilla.save(path3+'zz-paso2.xlsx')                # Escribe y chequea el borrado de la hoja Inventario


    # df22 : Data frame con las claves generadas : columnas A------->AV
    df=df22

    # Borra estas columnas
    df=df.drop(['Id_Predio','N_Inv','Edad_INV','Fecha_Inv','UTM_N','UTM_E','Clave_sup',\
                'Clave_dia','Clave_Rodal','Clave_Parcela'], axis=1)

    try:
        with pd.ExcelWriter(path3+'zz-paso2.xlsx', engine='openpyxl', mode='a') as writer:
            df.to_excel(writer, sheet_name='Inventario', index=False)
            #writer.close()  # Asegúrate de cerrar el writer después de usarlo
    except Exception as e:
        archi1.write(f"(1) Error: {e} *** "+ "\n")
    #    writer.save()
        
    #jj file = open(path3+'zz-paso1.xlsx')
    #jj file.close()

    #----------------------------------------------------
    # LEE PARAMETROS DE LA PLANILLA EXCEL POR HOJAS
    #----------------------------------------------------
    name_archivo = path3+'zz-paso2.xlsx'
    planilla = openpyxl.load_workbook(name_archivo)

    #wb = load_workbook("text.xlsx")
    #ws = wb.copy_worksheet(wb["sample"])
    #ws.title = "NewNameForCopiedSheet"
    planilla.move_sheet("Inventario", -(len(planilla.sheetnames)-1))

    # Selecciona las hojas de trabajo 
    df_P1 = planilla['Inventario']

    # Formatea con fondo Naranjo
    formato1 = Font(bold=True, italic=False, color='000000')  
    formato2 = PatternFill(start_color='00FF9900', fill_type = 'solid')
    for fila1 in df_P1["1:1"]:
        fila1.font = formato1
        fila1.fill = formato2

    df_P1.sheet_properties.tabColor = 'FF0000' # Pone color rojo a la hoja ['Inventario']
    df_P1.delete_cols(36, 3)

    # GENERA UN df CON Openpyxl
    data = df_P1.values
    # Get the first line in file as a header line - Pone en un arreglo la fila 1
    columns = next(data)[0:]
    # Create a DataFrame based on the second and subsequent lines of data - Pone en un arreglo la fila 1
    df_calyper   = pd.DataFrame(data, columns=columns)
    file_caliper = bb0 +'.xlsx'

    # df_calyper.to_excel(path3 + file_caliper ,'Inventario', index=False, header=True)
    # os.rename( path3 + file_caliper , path3 + bb0 + '_Trozador' + '.xlsx')

    #df_P1 = planilla['Inventario']
    #df_P1.title = 'Inventario-Validado' # Cambia el nombre a la hoja

    df_P2 = planilla['Modelo Altura']   
    df_P3 = planilla['Validacion']  
    df_P4 = planilla['Esquema Trozado']   
    df_P5 = planilla['Modelo Ahusamiento']   
    df_P6 = planilla['General']
    #df_P7 = planilla['LEER']

    nreg=len(df_P1['A']) # Numero de arboles

    #-----------------------------------
    # HOJA ['Modelo Altura']
    #-----------------------------------
    err_modeloH=0
    modeloH = df_P2['b2'].value   # Lee Modelo de altura
    modeloH1=modeloH

    if modeloH == 9 and kk3 >  0 : err_modeloH=2 ; modeloH= 8 # Cambia la opcion modeloH=9 a 8.
    if modeloH == 9 and kk3 == 0 : err_modeloH=3 ; modeloH= 9
    
    # # Valida si el modelo de altura es blanco o nulo
    # if modeloH == None      : modeloH=0
    # if type(modeloH) == str : modeloH=0
    # # modeloH1=modeloH

    # Valida si el modelo de altura es blanco o nulo
    if modeloH == None      : modeloH=8 ; err_modeloH= 1
    if type(modeloH) == str : modeloH=8 ; err_modeloH= 1
    modeloH1=modeloH

    if modeloH <1 or modeloH > 9:  # Si el modeloH esta fuera de rango se asigna la opcion 8
        modeloH1   = 8
        err_modeloH= 1
        
    sitio = df_P2['b3'].value   # Lee Modelo de INDICE DE SITIO

    #-----------------------------------
    try: # HOJA [VALIDACION]
    #-----------------------------------
    #-- VALIDA QUE LOS PARAMETROS DE VALIDACION SEAN SOLO NUMERICOS--------------

        dap_min   = df_P3['b3'].value
        dap_max   = df_P3['c3'].value

        ht_min    = df_P3['b4'].value
        ht_max    = df_P3['c4'].value

        hpoda_min = df_P3['b5'].value
        hpoda_max = df_P3['c5'].value

        hpoda_min_por = df_P3['b6'].value
        hpoda_max_por = df_P3['c6'].value

        co_esb_min = df_P3['b7'].value
        co_esb_max = df_P3['c7'].value

        ss= dap_min + 1
        ss= dap_max + 1
        ss= ht_min  + 1
        ss= ht_max  + 1 
        ss= hpoda_min  + 1
        ss= hpoda_max  + 1
        ss= hpoda_min_por  + 1
        ss= hpoda_max_por  + 1
        ss= co_esb_min + 1
        ss= co_esb_max + 1
        
        if co_esb_min == 0 or dap_min == 0 : co_esb_min=co_esb_min + ' '

    except:
    # dap_min, dap_max, ht_min,ht_max, hpoda_min,hpoda_max, hpoda_min_por,hpoda_max_por, co_esb_min,co_esb_max

        archi0.write('(5) ERROR - *** ERROR EN LOS RANGOS DE LA HOJA [VALIDACION] ***' + "\n")
        archi0.write('Revise el archivo de validacion.')

        archi0.close() 
        
        archi1.write('(5) ERROR - *** ERROR EN LOS RANGOS DE VALIDACION ***' + "\n") 
        archi1.write("                 - Revise los valores min y max de la hoja [Validacion] del archivo : "\
                    + arch_parcelas1 + "\n")  
        archi1.write("                 - Probablemente hay valores en blanco o alfanumericos."+"\n")  
        archi1.write("                 - Todos los datos de validacion deben estar ingresados entre : " + \
                    "[0 - Valor maximo] (excepto el coeficiente de esbeltez)."\
                    + "\n") 
        archi1.write("                 - Si tiene dudas use la planilla modelo de parcelas con los valores por defecto."\
                    +"\n"+"\n")  
        archi1.write('             *** PROGRAMA ABORTADO *** - Revise reporte de errores' + '\n')
        
        archi1.close()
        
        borra0()  # Borra archivos de paso : zz-paso1.xlsx, zz-paso2.xlsx, zz-paso1.csv'
        #directory_to_zip = path2
        directory_to_zip = path3
        output_filename = path3
        output_filename2 = path5

        # Create the zip file
        shutil.make_archive(output_filename, 'zip', directory_to_zip)

        # Verificar si la ruta termina en '/' y eliminarlo
        if output_filename.endswith('/'):
            output_filename = output_filename[:-1]

        if output_filename2.endswith('/'):
            output_filename2 = output_filename2[:-1]

        os.remove(temp_dir + '.zip')
        shutil.rmtree(temp_dir)    
        shutil.copy(output_filename+'.zip', output_filename2+'_SV_.zip')
        sys.exit('       *** PROGRAMA ABORTADO POR PROBLEMAS EN LA VALIDACION DE RANGOS - Revise reporte de errores (5) ***') 
    #-----------------------------------------------------------------------------

    #-----------------------------------
    # HOJA [General]
    #-----------------------------------
    cali_min=1
    cali_max=9

    gral_name_invent=str(df_P6['b2'].value) # Lee nombre del inventario
    gral_spp        =str(df_P6['b3'].value) # Lee nombre de la spp 
    gral_fecha      =str(df_P6['b4'].value) # Lee fecha del Inv
    gral_obs        =str(df_P6['b5'].value) # Lee Observaciones generales

    if gral_name_invent == None : gral_name_invent = ''
    if gral_spp         == None : gral_spp         = ''    
    if gral_fecha       == None : gral_fecha       = ''
    if gral_obs         == None : gral_obs         = ''

    op_graf_1       =df_P6['e2'].value # Lee Opcion de grafico para graficar o no los modelos de regresion
    op_graf_2       =df_P6['e3'].value # Lee Opcion de grafico para graficar o no los graficos de estadigrafos
    op_graf_3       =df_P6['e4'].value # Lee Opcion de grafico para graficar o no la relacion DAP-H por parcela

    op_graf_1 = str(op_graf_1).lower()
    op_graf_2 = str(op_graf_2).lower()
    op_graf_3 = str(op_graf_3).lower()

    if op_graf_1 != 'si' : op_graf_1='no'
    if op_graf_2 != 'si' : op_graf_2='no'
    if op_graf_3 != 'si' : op_graf_3='no'

    gral_name_invent= gral_name_invent[0:90]
    gral_spp        = gral_spp [0:40] 
    gral_fecha      = gral_fecha[0:40]
    gral_obs        = gral_obs[0:90]

    #----------------------------------------------------------------------------------
    # Calcula si existen mas de 99 rodales y si existen se detiene el programa.
    #----------------------------------------------------------------------------------    
    if n_rod>99 and op_graf_1 == 'si':         # Detecta si hay mas de 99 rodales 
    #    cierre2=1
        op_graf_1='no'
        
        archi0.write("\n" + '*** PROCESO ABORTADO - Revise reporte de errores ***'+ "\n")
        archi0.write('Revise el archivo de validacion.')
        
        archi1.write('(6) ADVERTENCIA - *** EL ARCHIVO DE PARCELAS TIENE MAS DE 99 RODALES ***' + "\n") 
        archi1.write("        - Se marco la opcion 'si' para graficar los modelos de regresion DAP-Altura por Rodal, ")
        archi1.write("pero el inventario tiene " + str(n_rod1) + " rodales." + "\n")
        archi1.write("        - Los modelos de regresion DAP-Altura por Rodal se grafican hasta un max. de 99 graficos."+"\n")
        archi1.write("        - Segun lo expuesto no se genero el grafico con los modelos de regresion."+"\n")
        archi1.write("        - Se recomiendan lotes de edades lo mas similares posibles para graficos de mejor calidad."+"\n")
        archi1.write("        - Mas de 99 rodales es un numero grande y puede ser facil perder el control de la informacion."
                +"\n")
        archi1.write("        - Esto es solo para graficar los modelos de regresion DAP-Altura, y no existe restriccion" +"\n")
        archi1.write("          para los graficos de estadigrafos y las alturas medidas de las parcelas." + "\n"+ "\n")
        
    #    borra0()  # Borra archivos de paso : zz-paso1.xlsx, zz-paso2.xlsx, zz-paso1.csv'

    #     archi0.close() 
    #     archi1.close() 
    #     sys.exit('       *** PROGRAMA ABORTADO POR PROBLEMAS DE VALIDACION (Hay mas de 99 rodales) (6) ***')

    #-----------------------------------
    # HOJA [Esquema Trozado] 
    # (1) - (altura de tocon), B3 (ancho de corte),"+" B4 (diametro de utilizacion)
    #-----------------------------------
    try: 
        htocon=df_P4['b2'].value
        ancho=df_P4['b3'].value
        dut=df_P4['b4'].value
        suma_tocon= htocon + ancho + dut
        
        if htocon <0 or htocon > 100 : htocon = htocon + ''
        if ancho  <0 or ancho  > 20 : ancho  = ancho  + ''
        if dut    <0 or dut    > 50 : dut    = dut    + ''
        
    except:
        archi0.write('(7) ERROR - *** ERROR EN LA LECTURA DEL ESQUEMA DE TROZADO ***' + "\n") 
        archi0.write('Revise el archivo de Errores.')
        archi0.close() # Cierra archivo de parametros
        
        archi1.write('(7) ERROR - *** ERROR EN LA LECTURA DEL ESQUEMA DE TROZADO ***' + "\n") 
        archi1.write("                 - Revise las celdas B2 (altura de tocon), B3 (ancho de corte),"\
                    +" B4 (diametro de utilizacion)"+"\n"\
                    "                   de la hoja [Esquema Trozado] del archivo de parcelas. "+ "\n")   
        archi1.write("                 - Los rangos permitidos son :"+ "\n")
        archi1.write("                       > Altura de Tocon (cm)         : 0 - 100"+ "\n")
        archi1.write("                       > Ancho de corte sierra (cm)   : 0 - 20"+ "\n")
        archi1.write("                       > Diametro de Utilizacion (cm) : 0 - 50"+ "\n")
        archi1.write("                 - Si tiene dudas use la planilla modelo de parcelas con los valores por defecto."\
                    +"\n"+"\n")
        
        borra0()  # Borra archivos de paso : zz-paso1.xlsx, zz-paso2.xlsx, zz-paso1.csv'
        
        archi1.write('             *** PROGRAMA ABORTADO *** - Revise reporte de errores (7)' + '\n')
        archi1.close()
        #directory_to_zip = path2
        directory_to_zip = path3
        output_filename = path3
        output_filename2 = path5

        # Create the zip file
        shutil.make_archive(output_filename, 'zip', directory_to_zip)

        # Verificar si la ruta termina en '/' y eliminarlo
        if output_filename.endswith('/'):
            output_filename = output_filename[:-1]

        if output_filename2.endswith('/'):
            output_filename2 = output_filename2[:-1]

        os.remove(temp_dir + '.zip')
        shutil.rmtree(temp_dir)    
        shutil.copy(output_filename+'.zip', output_filename2+'_SV_.zip') 
        sys.exit('       *** PROGRAMA ABORTADO POR PROBLEMAS EN LA VALIDACION DEL ESQUEMA DE TROZADO *** (7) ') 

    #-------------------------------------
    # Lectura de los nombres de producto
    #-------------------------------------
    # Nombre producto - Max 20 caracteres
    try:
        p1  = df_P4['a8'].value[0:20]
        p2  = df_P4['a9'].value[0:20]
        p3  = df_P4['a10'].value[0:20]
        p4  = df_P4['a11'].value[0:20]
        p5  = df_P4['a12'].value[0:20]
        p6  = df_P4['a13'].value[0:20]
        p7  = df_P4['a14'].value[0:20]
        p8  = df_P4['a15'].value[0:20]
        p9  = df_P4['a16'].value[0:20]
        p10 = df_P4['a17'].value[0:20]

        Npr=[len(str(p1)),len(str(p2)),len(str(p3)),len(str(p4)),len(str(p5)),len(str(p6)),len(str(p7)),len(str(p8)),
            len(str(p9)),len(str(p10))]
        min_Npr = min(Npr)
        if min_Npr <= 3 : min_Npr=min_Npr + ''
            
    except:
        archi0.write("\n" + '*** PROCESO ABORTADO - Revise reporte de errores ***'+ "\n")
            
        archi1.write('(8) ERROR - *** ERROR EN LA LECTURA DE LOS NOMBRES DE PRODUCTOS DEL ESQUEMA DE TROZADO ***'  + "\n") 
        archi1.write("                - Ningun nombre de cada uno de los 10 productos puede estar en blanco, y ademas" +"\n")
        archi1.write("                  deben tener un minimo de 4 caracteres."  + "\n")

        borra0()  # Borra archivos de paso : zz-paso1.xlsx, zz-paso2.xlsx, zz-paso1.csv'

        archi1.write('            *** PROGRAMA ABORTADO *** - Revise reporte de errores ' + '\n')
        archi0.close() 
        archi1.close()
        #directory_to_zip = path2
        directory_to_zip = path3
        output_filename = path3
        output_filename2 = path5

        # Create the zip file
        shutil.make_archive(output_filename, 'zip', directory_to_zip)

        # Verificar si la ruta termina en '/' y eliminarlo
        if output_filename.endswith('/'):
            output_filename = output_filename[:-1]

        if output_filename2.endswith('/'):
            output_filename2 = output_filename2[:-1]

        os.remove(temp_dir + '.zip')
        shutil.rmtree(temp_dir)    
        shutil.copy(output_filename+'.zip', output_filename2+'_SV_.zip') 
        sys.exit('       *** PROGRAMA ABORTADO POR PROBLEMAS EN LA VALIDACION DEL ESQUEMA DE TROZADO (8) ***')

    #-------------------------------------
    # Lectura de los diametros de trozado
    #-------------------------------------
    try:
        d1=df_P4['b8'].value
        d2=df_P4['b9'].value
        d3=df_P4['b10'].value
        d4=df_P4['b11'].value
        d5=df_P4['b12'].value
        d6=df_P4['b13'].value
        d7=df_P4['b14'].value
        d8=df_P4['b15'].value
        d9=df_P4['b16'].value
        d10=df_P4['b17'].value

        suma_diametro=d1+d2+d3+d4+d5+d6+d7+d8+d9+d10
        
        DD  = [d1,d2,d3,d4,d5,d6,d7,d8,d9,d10]
        
        DD_lim = 100 # Diametro de trozado maximo
        if len([i for i in DD if i > DD_lim]) >0 : DD_lim= DD_lim + '' # N° datos > maximo
        
    except:
        archi0.write("\n" + '*** PROCESO ABORTADO - Revise reporte de errores ***'+ "\n")
            
        archi1.write('(9) ERROR - *** ERROR EN LA LECTURA DE LOS DIAMETROS DE PRODUCTOS ***'  + "\n")
        archi1.write("                 - Revise columa B (Diam Troza) de la hoja [Esquema Trozado] del archivo de parcelas. "\
                    + "\n")
        archi1.write("                 - Todos los datos de diametro deben ser numericos y deben estar ingresados. "+ "\n")
        archi1.write("                 - Los diametros de trozado deben ser >= 0 para todos los productos validos." + "\n")
        archi1.write("                 - Los diametros para los productos no utilizados 'SIEMPRE' deben tener valor = 0."  + "\n")
        archi1.write("                 - Si no se definio un producto digitar 'cero'. "+ "\n")
        archi1.write("                 - El rango de diametro de utilizacion permitido va entre 0-100 cm. "+ "\n")
        archi1.write("                 - Si tiene dudas use la planilla modelo de parcelas con los valores por defecto."\
                    +"\n"+"\n")  

        archi1.write('(9) ERROR - *** ERROR EN LA LECTURA DEL ESQUEMA DE TROZADO ***' + "\n") 
        borra0()  # Borra archivos de paso : zz-paso1.xlsx, zz-paso2.xlsx, zz-paso1.csv'

        archi1.write('              *** PROGRAMA ABORTADO *** - Revise reporte de errores ' + '\n')
        archi0.close() 
        archi1.close() 
        #directory_to_zip = path2
        directory_to_zip = path3
        output_filename = path3
        output_filename2 = path5

        # Create the zip file
        shutil.make_archive(output_filename, 'zip', directory_to_zip)

        # Verificar si la ruta termina en '/' y eliminarlo
        if output_filename.endswith('/'):
            output_filename = output_filename[:-1]

        if output_filename2.endswith('/'):
            output_filename2 = output_filename2[:-1]

        os.remove(temp_dir + '.zip')
        shutil.rmtree(temp_dir)    
        shutil.copy(output_filename+'.zip', output_filename2+'_SV_.zip')
        sys.exit('       *** PROGRAMA ABORTADO POR PROBLEMAS DE VALIDACION EN LOS DIAMETROS DE TROZADO (9) ***')

    #-----------------------------------
    # Lectura de los largos de trozado
    #-----------------------------------
    try:
        l1=df_P4['c8'].value
        l2=df_P4['c9'].value
        l3=df_P4['c10'].value
        l4=df_P4['c11'].value
        l5=df_P4['c12'].value
        l6=df_P4['c13'].value
        l7=df_P4['c14'].value
        l8=df_P4['c15'].value
        l9=df_P4['c16'].value
        l10=df_P4['c17'].value

        suma_largo=l1+l2+l3+l4+l5+l6+l7+l8+l9+l10
        
        LL = [l1,l2,l3,l4,l5,l6,l7,l8,l9,l10]
        
        LL_lim = 50 # Largo de trozado maximo
        if len([i for i in LL if i > LL_lim]) >0 : LL_lim= LL_lim + ''
        
    except Exception as e:
        archi1.write(f"(1) Error: {e} *** ")
        archi0.write("\n" + '*** PROCESO ABORTADO - Revise el reporte de errores ***'+ "\n")
            
        archi1.write('(10) ERROR - *** ERROR EN LA LECTURA DE LOS LARGOS DE PRODUCTOS ***'  + "\n")
        archi1.write("                 - Revise columa C (Largo) de la hoja [Esquema Trozado] del archivo de parcelas. "\
                    + "\n")
        archi1.write("                 - Todos los datos de largo deben ser numericos y deben estar ingresados. "+ "\n")
        archi1.write("                 - Los largos de trozado deben ser >= 0 para todos los productos validos." + "\n")
        archi1.write("                 - Los largos para los productos no utilizados 'SIEMPRE' deben tener valor = 0."  + "\n")
        archi1.write("                 - Si no se definio un producto digitar 'cero'. "+ "\n")
        archi1.write("                 - El rango del largo de trozado permitido va entre 0-50 m. "+ "\n")
        archi1.write("                 - Si tiene dudas use la planilla modelo de parcelas con los valores por defecto."\
                    +"\n"+"\n")  

        archi1.write('(10) ERROR - *** ERROR EN LA LECTURA DEL ESQUEMA DE TROZADO ***' + "\n") 

        borra0()  # Borra archivos de paso : zz-paso1.xlsx, zz-paso2.xlsx, zz-paso1.csv'

        archi1.write('              *** PROGRAMA ABORTADO *** - Revise reporte de errores (10) ' + '\n')
        archi0.close() 
        archi1.close() 
        #directory_to_zip = path2
        directory_to_zip = path3
        output_filename = path3
        output_filename2 = path5

        # Create the zip file
        shutil.make_archive(output_filename, 'zip', directory_to_zip)

        # Verificar si la ruta termina en '/' y eliminarlo
        if output_filename.endswith('/'):
            output_filename = output_filename[:-1]

        if output_filename2.endswith('/'):
            output_filename2 = output_filename2[:-1]

        os.remove(temp_dir + '.zip')
        shutil.rmtree(temp_dir)    
        shutil.copy(output_filename+'.zip', output_filename2+'_SV_.zip')
        sys.exit('       *** PROGRAMA ABORTADO POR PROBLEMAS DE VALIDACION EN LOS LARGOS DE TROZADO (10) ***')


    PP = [p1,p2,p3,p4,p5,p6,p7,p8,p9,p10]
    PP = [x.replace(" ", "_") for x in PP]

    NP = [1,1,1,1,1,1,1,1,1,1]

    indice1=10
    indice2=10

    if 0 in DD: indice1 = DD.index(0) # Consulta por 0 y su posicion
    if 0 in LL: indice2 = LL.index(0) # Consulta por 0 y su posicion    
    indice=min([indice1,indice2])

    if indice == 10 : dut=DD[indice-1]
    dut =DD[indice-1]

    for i in range(indice,10):
        PP[i]='--------------------'
        DD[i]=0
        LL[i]=0
        NP[i]=0
        
    if (DD[0] == 0 or LL[0] == 0) :
            archi0.write("\n" + '*** PROCESO ABORTADO - Revise el reporte de errores ***'+ "\n")

            archi1.write('(11) ERROR - *** EL PRODUCTO 1 DEBE ESTAR DEFINIDO ***'  + "\n")
            archi1.write("                 - No se puede correr el trozador sino existe al menos 1 producto." + "\n")
            archi1.write("                 - Todos los productos deben cumplir con los siguientes valores:"   + "\n")
            archi1.write("                   * Los nombres de los productos deben tener un numero minimo de 3 caracteres"   + "\n")
            archi1.write("                   * Rango del diametro de trozado permitido: [ 0.1-100 cm ] "+ "\n")
            archi1.write("                   * Rango del largo de trozado permitido   : [ 0.1-50  m ] "+ "\n")
            archi1.write("                 - Si tiene dudas use la planilla modelo de parcelas con los valores por defecto."\
                        +"\n"+"\n")  

            borra0()  # Borra archivos de paso : zz-paso1.xlsx, zz-paso2.xlsx, zz-paso1.csv'

            archi1.write('              *** PROGRAMA ABORTADO *** - Revise reporte de errores ' + '\n')
            archi0.close() 
            archi1.close()
            #directory_to_zip = path2
            directory_to_zip = path3
            output_filename = path3
            output_filename2 = path5

            # Create the zip file
            shutil.make_archive(output_filename, 'zip', directory_to_zip)

            # Verificar si la ruta termina en '/' y eliminarlo
            if output_filename.endswith('/'):
                output_filename = output_filename[:-1]

            if output_filename2.endswith('/'):
                output_filename2 = output_filename2[:-1]

            os.remove(temp_dir + '.zip')
            shutil.rmtree(temp_dir)    
            shutil.copy(output_filename+'.zip', output_filename2+'_SV_.zip') 
            sys.exit('       *** PROGRAMA ABORTADO POR PROBLEMAS DE VALIDACION EN LOS LARGOS DE TROZADO (11) ***')


    # LECTURA Sobre largo producto------------------------------------------------------------------
    try: # Columna D - Sobre Largo
        h1=df_P4['D8'].value
        h2=df_P4['D9'].value
        h3=df_P4['D10'].value
        h4=df_P4['D11'].value
        h5=df_P4['D12'].value
        h6=df_P4['D13'].value
        h7=df_P4['D14'].value
        h8=df_P4['D15'].value
        h9=df_P4['D16'].value
        h10=df_P4['D17'].value
        
        if h1  <0 or h1  > 100 : h1 = h1  + ''
        if h2  <0 or h2  > 100 : h2 = h2  + ''
        if h3  <0 or h3  > 100 : h3 = h3  + ''
        if h4  <0 or h4  > 100 : h4 = h4  + ''
        if h5  <0 or h5  > 100 : h5 = h5  + ''
        if h6  <0 or h6  > 100 : h6 = h6  + ''
        if h7  <0 or h7  > 100 : h7 = h7  + ''
        if h8  <0 or h8  > 100 : h8 = h8  + ''
        if h9  <0 or h9  > 100 : h9 = h9  + ''
        if h10 <0 or h10 > 100 : h10= h10 + ''
        
        suma_sobre_largo=h1+h2+h3+h4+h5+h6+h7+h8+h9+h10
    except:
        archi0.write('(12) ERROR - *** ERROR EN LA LECTURA DEL ESQUEMA DE TROZADO ***' + "\n")
        archi0.write('Revise el archivo de Errores.')
        archi0.close() # Cierra archivo de parametros
        
        archi1.write('(12) ERROR - *** ERROR EN LA LECTURA DEL ESQUEMA DE TROZADO ***' + "\n") 
        archi1.write("                 - Revise columa D (Sobre Largo) de la hoja [Esquema Trozado] del archivo de parcelas."\
                    + "\n") 
        archi1.write("                 - Todos los datos de sobre-largo deben estar ingresados. "+ "\n")
        archi1.write("                 - Si no se definio el producto digitar 'cero'. "+ "\n")
        archi1.write("                 - El rango de sobre largo de troza permitido va entre 0-100 cm. "+ "\n")
        archi1.write("                 - Si tiene dudas use la planilla modelo de parcelas con los valores por defecto."\
                    +"\n"+"\n")  
        archi1.write('             *** PROGRAMA ABORTADO *** - Revise reporte de errores' + '\n')
        archi1.close() 
        
        borra0()  # Borra archivos de paso : zz-paso1.xlsx, zz-paso2.xlsx, zz-paso1.csv'
        #directory_to_zip = path2
        directory_to_zip = path3
        output_filename = path3
        output_filename2 = path5

        # Create the zip file
        shutil.make_archive(output_filename, 'zip', directory_to_zip)

        # Verificar si la ruta termina en '/' y eliminarlo
        if output_filename.endswith('/'):
            output_filename = output_filename[:-1]

        if output_filename2.endswith('/'):
            output_filename2 = output_filename2[:-1]

        os.remove(temp_dir + '.zip')
        shutil.rmtree(temp_dir)     
        shutil.copy(output_filename+'.zip', output_filename2+'_SV_.zip')
        sys.exit('       *** PROGRAMA ABORTADO POR PROBLEMAS EN LA VALIDACION DEL ESQUEMA DE TROZADO (12) ***') 

    # LECTURA CALIDAD1 rango 1 troza - Hoja [Esquema de trozado]------------------------------------------
    try:
        q1=df_P4['e8'].value
        q2=df_P4['e9'].value
        q3=df_P4['e10'].value
        q4=df_P4['e11'].value
        q5=df_P4['e12'].value
        q6=df_P4['e13'].value
        q7=df_P4['e14'].value
        q8=df_P4['e15'].value
        q9=df_P4['e16'].value
        q10=df_P4['e17'].value
        
        if q1  > 9 or q1  < 1: q1=' '
        if q2  > 9 or q2  < 1: q2=' '
        if q3  > 9 or q3  < 1: q3=' '
        if q4  > 9 or q4  < 1: q4=' '
        if q5  > 9 or q5  < 1: q5=' '
        if q6  > 9 or q6  < 1: q6=' '
        if q7  > 9 or q7  < 1: q7=' '
        if q8  > 9 or q8  < 1: q8=' '
        if q9  > 9 or q9  < 1: q9=' '
        if q10 > 9 or q10 < 1: q10=' '
            
        suma_q1=q1+q2+q3+q4+q5+q6+q7+q8+q9+q10
    except:
        archi0.write('(13) ERROR - *** ERROR EN LA LECTURA DEL ESQUEMA DE TROZADO ***' + "\n")
        archi0.write('Revise el archivo de Errores.')
        archi0.close() # Cierra archivo de parametros
        
        archi1.write('(13) ERROR - *** ERROR EN LA LECTURA DEL ESQUEMA DE TROZADO ***' + "\n") 
        archi1.write("                 - Revise columa E (Rango 1 Calidad) de la hoja [Esquema Trozado]"+\
                    " del archivo de parcelas." + "\n")
        archi1.write("                 - Rangos posibles de calidad : 1-9" + "\n")
        archi1.write("                 - Todos los datos de calidad 1 (C1 parcelas) deben estar ingresados. "+ "\n") 
        archi1.write("                 - Si tiene dudas use la planilla modelo de parcelas con los valores por defecto."\
                    +"\n"+"\n")  
        archi1.write('            *** PROGRAMA ABORTADO *** - Revise reporte de errores' + '\n')
        
        archi1.close()   

        borra0()  # Borra archivos de paso : zz-paso1.xlsx, zz-paso2.xlsx, zz-paso1.csv'
        #directory_to_zip = path2
        directory_to_zip = path3
        output_filename = path3
        output_filename2 = path5

        # Create the zip file
        shutil.make_archive(output_filename, 'zip', directory_to_zip)

        # Verificar si la ruta termina en '/' y eliminarlo
        if output_filename.endswith('/'):
            output_filename = output_filename[:-1]

        if output_filename2.endswith('/'):
            output_filename2 = output_filename2[:-1]

        os.remove(temp_dir + '.zip')
        shutil.rmtree(temp_dir)   
        shutil.copy(output_filename+'.zip', output_filename2+'_SV_.zip')
        sys.exit('       *** PROGRAMA ABORTADO POR PROBLEMAS EN LA VALIDACION DEL ESQUEMA DE TROZADO (13) ***') 

    # LECTURA Calidad2 rango 2 troza - Hoja [Esquema de trozado]----------------------------------------------
    try:
        # Calidad final troza
        qq1=df_P4['f8'].value
        qq2=df_P4['f9'].value
        qq3=df_P4['f10'].value
        qq4=df_P4['f11'].value
        qq5=df_P4['f12'].value
        qq6=df_P4['f13'].value
        qq7=df_P4['f14'].value
        qq8=df_P4['f15'].value
        qq9=df_P4['f16'].value
        qq10=df_P4['f17'].value
        
        if qq1  > 9 or qq1  < 1: qq1=' '
        if qq2  > 9 or qq2  < 1: qq2=' '
        if qq3  > 9 or qq3  < 1: qq3=' '
        if qq4  > 9 or qq4  < 1: qq4=' '
        if qq5  > 9 or qq5  < 1: qq5=' '
        if qq6  > 9 or qq6  < 1: qq6=' '
        if qq7  > 9 or qq7  < 1: qq7=' '
        if qq8  > 9 or qq8  < 1: qq8=' '
        if qq9  > 9 or qq9  < 1: qq9=' '
        if qq10 > 9 or qq10 < 1: qq10=' '
            
        suma_q2=qq1+qq2+qq3+qq4+qq5+qq6+qq7+qq8+qq9+qq10
    except:
        archi0.write('(14) ERROR - *** ERROR EN LA LECTURA DEL ESQUEMA DE TROZADO ***' + "\n") 
        archi0.write('Revise el archivo de Errores.')
        archi0.close() # Cierra archivo de parametros
        
        archi1.write('(14) ERROR - *** ERROR EN LA LECTURA DEL ESQUEMA DE TROZADO ***' + "\n") 
        archi1.write("                 - Revise columa F (Rango 2 Calidad) de la hoja"+\
                    " [Esquema Trozado] del archivo de parcelas." + "\n")    
        archi1.write("                 - Rangos posibles de calidad : 1-9" + "\n")
        archi1.write("                 - Todos los datos de calidad 2 deben estar ingresados. "+ "\n") 
        archi1.write("                 - Si tiene dudas use la planilla modelo de parcelas con los valores por defecto."\
                    +"\n"+"\n")  
        archi1.write('             *** PROGRAMA ABORTADO *** - Revise reporte de errores' + '\n')
        
        archi1.close() 
        
        borra0()  # Borra archivos de paso : zz-paso1.xlsx, zz-paso2.xlsx, zz-paso1.csv'
        #directory_to_zip = path2
        directory_to_zip = path3
        output_filename = path3
        output_filename2 = path5

        # Create the zip file
        shutil.make_archive(output_filename, 'zip', directory_to_zip)

        # Verificar si la ruta termina en '/' y eliminarlo
        if output_filename.endswith('/'):
            output_filename = output_filename[:-1]

        if output_filename2.endswith('/'):
            output_filename2 = output_filename2[:-1]

        os.remove(temp_dir + '.zip')
        shutil.rmtree(temp_dir)    
        shutil.copy(output_filename+'.zip', output_filename2+'_SV_.zip')
        sys.exit('       *** PROGRAMA ABORTADO POR PROBLEMAS EN LA VALIDACION DEL ESQUEMA DE TROZADO (14) ***') 

    # LECTURA PODA del producto---------------------------------------------------------------------
    try:
        po1=df_P4['g8'].value
        po2=df_P4['g9'].value
        po3=df_P4['g10'].value
        po4=df_P4['g11'].value
        po5=df_P4['g12'].value
        po6=df_P4['g13'].value
        po7=df_P4['g14'].value
        po8=df_P4['g15'].value
        po9=df_P4['g16'].value
        po10=df_P4['g17'].value
        suma_poda=po1+po2+po3+po4+po5+po6+po7+po8+po9+po10
        
        if po1  != 0 and po1  != 1 : po1 = po1+'a'
        if po2  != 0 and po2  != 1 : po2 = po2+'a'
        if po3  != 0 and po3  != 1 : po3 = po3+'a'
        if po4  != 0 and po4  != 1 : po4 = po4+'a'
        if po5  != 0 and po5  != 1 : po5 = po5+'a'
        if po6  != 0 and po6  != 1 : po6 = po6+'a'
        if po7  != 0 and po7  != 1 : po7 = po7+'a'
        if po8  != 0 and po8  != 1 : po8 = po8+'a'
        if po9  != 0 and po9  != 1 : po9 = po9+'a'
        if po10 != 0 and po10 != 1 : po10=po10+'a'
            
    except:
        archi0.write('(15) ERROR - *** ERROR EN LA LECTURA DEL ESQUEMA DE TROZADO ***' + "\n") 
        archi0.write('Revise el archivo de Errores.')
        archi0.close() # Cierra archivo de parametros
        
        archi1.write('(15) ERROR - *** ERROR EN LA LECTURA DEL ESQUEMA DE TROZADO ***' + "\n") 
        archi1.write("                 - Revise columa G (Poda) de la hoja"\
                    + "[Esquema Trozado] del archivo de parcelas." + "\n")    
        archi1.write("                 - Los valores posibles pueden ser '1' o '0':" + "\n")
        archi1.write("                 - (1) : Se poda la troza."           + "\n")
        archi1.write("                 - (0) : No se poda la troza."        + "\n") 
        archi1.write("                 - Todos los datos de poda deben estar ingresados. "+ "\n") 
        archi1.write("                 - Si tiene dudas use la planilla modelo de parcelas con los valores por defecto."\
                    +"\n"+"\n")  
        archi1.write('             *** PROGRAMA ABORTADO *** - Revise reporte de errores' + '\n')
        
        archi1.close()
        
        borra0()  # Borra archivos de paso : zz-paso1.xlsx, zz-paso2.xlsx, zz-paso1.csv'
        #directory_to_zip = path2
        directory_to_zip = path3
        output_filename = path3
        output_filename2 = path5

        # Create the zip file
        shutil.make_archive(output_filename, 'zip', directory_to_zip)

        # Verificar si la ruta termina en '/' y eliminarlo
        if output_filename.endswith('/'):
            output_filename = output_filename[:-1]

        if output_filename2.endswith('/'):
            output_filename2 = output_filename2[:-1]

        os.remove(temp_dir + '.zip')
        shutil.rmtree(temp_dir)    
        shutil.copy(output_filename+'.zip', output_filename2+'_SV_.zip')
        sys.exit('       *** PROGRAMA ABORTADO POR PROBLEMAS EN LA VALIDACION DEL ESQUEMA DE TROZADO (15) ***') 

    # LECTURA Unidad de volumen (m3 - JAS)-------------------------------------------------------
    try:
        v1=df_P4['h8'].value  ;   v1=str(v1)
        v2=df_P4['h9'].value  ;   v2=str(v2)
        v3=df_P4['h10'].value ;   v3=str(v3)
        v4=df_P4['h11'].value ;   v4=str(v4)
        v5=df_P4['h12'].value ;   v5=str(v5)
        v6=df_P4['h13'].value ;   v6=str(v6)
        v7=df_P4['h14'].value ;   v7=str(v7)
        v8=df_P4['h15'].value ;   v8=str(v8)
        v9=df_P4['h16'].value ;   v9=str(v9)
        v10=df_P4['h17'].value ; v10=str(v10)
            
        if v1  != 'm3' and v1  != 'JAS' : v1 = v1+1
        if v2  != 'm3' and v2  != 'JAS' : v2 = v2+1
        if v3  != 'm3' and v3  != 'JAS' : v3 = v3+1
        if v4  != 'm3' and v4  != 'JAS' : v4 = v4+1
        if v5  != 'm3' and v5  != 'JAS' : v5 = v5+1
        if v6  != 'm3' and v6  != 'JAS' : v6 = v6+1
        if v7  != 'm3' and v7  != 'JAS' : v7 = v7+1
        if v8  != 'm3' and v8  != 'JAS' : v8 = v8+1
        if v9  != 'm3' and v9  != 'JAS' : v9 = v9+1
        if v10 != 'm3' and v10 != 'JAS' : v10=v10+1
    except:
        archi0.write('(16) ERROR - *** ERROR EN LA LECTURA DEL ESQUEMA DE TROZADO ***' + "\n") 
        archi0.write('Revise el archivo de Errores.')
        archi0.close() # Cierra archivo de parametros
        
        archi1.write('(16) ERROR - *** ERROR EN LA LECTURA DEL ESQUEMA DE TROZADO ***' + "\n") 
        archi1.write("                 - Revise columa H (Unidad de Volumen) de la hoja"\
                    + "[Esquema Trozado] del archivo de parcelas." + "\n") 
        archi1.write("                 - Todos los datos de volumen deben estar ingresados ('m3' o 'JAS'). "+ "\n") 
        archi1.write("                 - Si tiene dudas use la planilla modelo de parcelas con los valores por defecto."\
                    +"\n"+"\n")  
        archi1.write('             *** PROGRAMA ABORTADO *** - Revise reporte de errores' + '\n')
        archi1.close()
        
        borra0()  # Borra archivos de paso : zz-paso1.xlsx, zz-paso2.xlsx, zz-paso1.csv'
        #directory_to_zip = path2
        directory_to_zip = path3
        output_filename = path3
        output_filename2 = path5

        # Create the zip file
        shutil.make_archive(output_filename, 'zip', directory_to_zip)

        # Verificar si la ruta termina en '/' y eliminarlo
        if output_filename.endswith('/'):
            output_filename = output_filename[:-1]

        if output_filename2.endswith('/'):
            output_filename2 = output_filename2[:-1]

        os.remove(temp_dir + '.zip')
        shutil.rmtree(temp_dir)     
        shutil.copy(output_filename+'.zip', output_filename2+'_SV_.zip')
        sys.exit('       *** PROGRAMA ABORTADO POR PROBLEMAS EN LA VALIDACION DEL ESQUEMA DE TROZADO (16) ***') 


    # LECTURA Factor de descuento -------------------------------------------------------
    try:
        F1 =df_P4['I8'].value
        F2 =df_P4['I9'].value
        F3 =df_P4['I10'].value
        F4 =df_P4['I11'].value
        F5 =df_P4['I12'].value
        F6 =df_P4['I13'].value
        F7 =df_P4['I14'].value
        F8 =df_P4['I15'].value
        F9 =df_P4['I16'].value
        F10=df_P4['I17'].value
        
        FdVol = 2 # Factor de descuento volumen
        if F1  <0 or F1  > FdVol : F1 = F1  + ''  
        if F2  <0 or F2  > FdVol : F2 = F2  + ''
        if F3  <0 or F3  > FdVol : F3 = F3  + ''
        if F4  <0 or F4  > FdVol : F4 = F4  + ''
        if F5  <0 or F5  > FdVol : F5 = F5  + ''
        if F6  <0 or F6  > FdVol : F6 = F6  + ''
        if F7  <0 or F7  > FdVol : F7 = F7  + ''
        if F8  <0 or F8  > FdVol : F8 = F8  + ''
        if F9  <0 or F9  > FdVol : F9 = F9  + ''
        if F10 <0 or F10 > FdVol : F10= F10 + ''

    except:
        archi0.write('(17) ERROR - *** ERROR EN LA LECTURA DEL ESQUEMA DE TROZADO ***' + "\n") 
        archi0.write('Revise el archivo de Errores.')
        archi0.close() # Cierra archivo de parametros
        
        archi1.write('(17) ERROR - *** ERROR EN LA LECTURA DEL ESQUEMA DE TROZADO ***' + "\n") 
        archi1.write("                  - Revise columa I (Ponderador de descuento de Volumen) de la hoja "\
                    + "[Esquema Trozado] del archivo de parcelas." + "\n") 
        archi1.write("                  - Todos los ponderadores de volumen deben estar entre 0 y 2.0."+ "\n") 
        archi1.write("                  - Si tiene dudas use la planilla modelo de parcelas con los valores por defecto."\
                    +"\n"+"\n")  
        archi1.write('             *** PROGRAMA ABORTADO *** - Revise reporte de errores' + '\n')
        archi1.close()
        
        borra0()  # Borra archivos de paso : zz-paso1.xlsx, zz-paso2.xlsx, zz-paso1.csv'
        #directory_to_zip = path2
        directory_to_zip = path3
        output_filename = path3
        output_filename2 = path5

        # Create the zip file
        shutil.make_archive(output_filename, 'zip', directory_to_zip)

        # Verificar si la ruta termina en '/' y eliminarlo
        if output_filename.endswith('/'):
            output_filename = output_filename[:-1]

        if output_filename2.endswith('/'):
            output_filename2 = output_filename2[:-1]

        os.remove(temp_dir + '.zip')
        shutil.rmtree(temp_dir)    
        shutil.copy(output_filename+'.zip', output_filename2+'_SV_.zip')
        sys.exit('       *** PROGRAMA ABORTADO POR PROBLEMAS EN LA VALIDACION DEL ESQUEMA DE TROZADO (17) ***') 

    ##### jaime
    # LECTURA DE LA HOJA [MODELO DE AHUSAMIENTO]
    try:
        id_modelo=df_P5['b2'].value
        if id_modelo < 1 or id_modelo > 3: id_modelo=' ' + 1
    except:
        archi0.write('(18) ERROR - *** ERROR EN EL ID DEL MODELO DE AHUSAMIENTO ***' + "\n") 
        archi0.write('Revise el archivo de Errores.')
        archi0.close() # Cierra archivo de parametros
        
        archi1.write('(18) ERROR - *** ERROR EN EL ID DEL MODELO DE AHUSAMIENTO ***' + "\n") 
        archi1.write("                 - Revise la celda B2 de la hoja"\
                    + " [Modelo Ahusamiento] del archivo de parcelas." + "\n")    
        archi1.write("                 - (Al momento hay definidos 3 modelos de ahusamiento)." + "\n") 
        archi1.write("                 - Opciones posibles: 1,2,3" + "\n")
        archi1.write("                 - Si tiene dudas use la planilla modelo de parcelas con los valores por defecto."\
                    +"\n"+"\n")  
        archi1.write('             *** PROGRAMA ABORTADO *** - Revise reporte de errores' + '\n')
        
        borra0()  # Borra archivos de paso : zz-paso1.xlsx, zz-paso2.xlsx, zz-paso1.csv'
        
        archi1.close()
        #directory_to_zip = path2
        directory_to_zip = path3
        output_filename = path3
        output_filename2 = path5

        # Create the zip file
        shutil.make_archive(output_filename, 'zip', directory_to_zip)

        # Verificar si la ruta termina en '/' y eliminarlo
        if output_filename.endswith('/'):
            output_filename = output_filename[:-1]

        if output_filename2.endswith('/'):
            output_filename2 = output_filename2[:-1]

        os.remove(temp_dir + '.zip')
        shutil.rmtree(temp_dir)    
        shutil.copy(output_filename+'.zip', output_filename2+'_SV_.zip') 
        sys.exit('       *** PROGRAMA ABORTADO POR PROBLEMAS EN LA VALIDACION DE LA HOJA [MODELO DE AHUSAMIENTO] (18) ***') 

    try:
        especie  =str(df_P5['b3'].value)
        if especie == None : especie = ''
        
        Detalle  =str(df_P5['b4'].value)
        if Detalle == None : Detalle = ''
        
        especie  = especie.replace(" ",'_')
        Detalle  = Detalle.replace(" ",'_')
        
        especie = especie[0:35]
        Detalle = Detalle[0:35]
        
        b1       =df_P5['b7'].value
        b2       =df_P5['b8'].value
        b3       =df_P5['b9'].value
        b4       =df_P5['b10'].value
        b5       =df_P5['b11'].value
        b6       =df_P5['b12'].value
        b7       =df_P5['b13'].value
        b8       =df_P5['b14'].value
        suma_coef=b1+b2+b3+b4+b5+b6+b7+b8
    except:
        archi0.write('(19) ERROR - *** ERROR EN LA LECTURA DE LOS COEFICIENTES DE LA HOJA [MODELO DE AHUSAMIENTO] ***' + "\n") 
        archi0.write('Revise el archivo de validacion.')
        archi0.close() # Cierra archivo de parametros
        
        archi1.write('(19) ERROR - *** ERROR EN LA LECTURA DE LOS COEFS. DE LA HOJA [MODELO DE AHUSAMIENTO] ***' + "\n") 
        archi1.write("                 - Revise columa B (celdas B7-B14) de la hoja"\
                    + "[Modelo Ahusamiento] del archivo de parcelas." + "\n") 
        archi1.write("                 - Todos los valores de estas celdas deben ser numericos." + "\n")
        archi1.write("                 - Si el modelo no tiene coeficiente llenar con 0." + "\n") 
        archi1.write("                 - Si tiene dudas use la planilla modelo de parcelas con los valores por defecto."\
                    +"\n"+"\n")  
        archi1.write('             *** PROGRAMA ABORTADO *** - Revise reporte de errores' + '\n')
        
        borra0()  # Borra archivos de paso : zz-paso1.xlsx, zz-paso2.xlsx, zz-paso1.csv'
        
        archi1.close()
        #directory_to_zip = path2
        directory_to_zip = path3
        output_filename = path3
        output_filename2 = path5

        # Create the zip file
        shutil.make_archive(output_filename, 'zip', directory_to_zip)

        # Verificar si la ruta termina en '/' y eliminarlo
        if output_filename.endswith('/'):
            output_filename = output_filename[:-1]

        if output_filename2.endswith('/'):
            output_filename2 = output_filename2[:-1]

        os.remove(temp_dir + '.zip')
        shutil.rmtree(temp_dir)    
        shutil.copy(output_filename+'.zip', output_filename2+'_SV_.zip') 
        sys.exit('       *** PROGRAMA ABORTADO POR PROBLEMAS EN LA VALIDACION DE LA HOJA [MODELO DE AHUSAMIENTO] (19) ***') 



    archi0=open(archivo_p + ".txt","a")
    # ESCRIBE EL ARCHIVO DE PARAMETROS DE LA CORRIDA
    archi0.write("\n")
    archi0.write('NOMBRE INVENTARIO : ' + gral_name_invent + "\n")
    archi0.write('- Especie           : ' + gral_spp         + "\n")
    archi0.write('- Fecha             : ' + str(gral_fecha)  + "\n")
    archi0.write('- Observaciones     : ' + gral_obs         + "\n"+"\n")

    archi0.write('GRAFICOS' + "\n")
    archi0.write('- 1) Grafica Modelos de Regresion DAP-H  (maximo 99 rodales) : ' + op_graf_1+"\n")
    archi0.write('- 2) Grafica Estadigrafos Multiples (sin limite de rodales)  : ' + op_graf_2+"\n")
    archi0.write('- 3) Grafica por parcela la relacion DAP-Altura              : ' + op_graf_3+"\n")
    archi0.write('     ----> La leyenda de las parcelas puede sobrepasarse si el nombre de predio tiene' + "\n")
    archi0.write('           mas de 30 caracteres, y esto puede generar un problema de visualizacion de '+ "\n")
    archi0.write('           de la identificacion de la parcela.' + "\n")
    archi0.write('     ----> Para una mejor visualizacion disminuya el largo de nombre del predio.' +"\n"+"\n")

    #--------------------------------------------------------------------------------------------------------
    if err_modeloH == 0 :
        
        if modeloH <= 4 :                  label=' (Se estima la altura para todos los arboles).' 
        if modeloH >= 5 and modeloH <= 8 : label=' (Se estima la altura solo para los arboles no medidos).'
        
        archi0.write('OPCION DE ALTURA : ' + str(modeloH) + label + "\n")    
        if modeloH == 1 or modeloH == 5: archi0.write('- Modelo ajustado : H = a + b*DAP           ' + "\n"+ "\n")
        if modeloH == 2 or modeloH == 6: archi0.write('- Modelo ajustado : H = a + b*exp(-0.05*DAP)' + "\n"+ "\n")
        if modeloH == 3 or modeloH == 7: archi0.write('- Modelo ajustado : H = a + b*ln(DAP)       ' + "\n"+ "\n") 
        if modeloH == 4 or modeloH == 8:
            archi0.write('Modelo de mejor correlacion entre :   ' + "\n") 
            archi0.write('         1) H = a + b*DAP             ' + "\n") 
            archi0.write('         2) H = a + b*exp(-0.05*DAP)  ' + "\n")
            archi0.write('         3) H = a + b*ln(DAP)         ' + "\n"+ "\n")   
                            
    if err_modeloH == 1 :
        archi0.write('OPCION DE ALTURA : '+str(modeloH)+'** (Se estima la altura solo para los arboles no medidos).'+"\n")
        archi0.write('- (**) La opcion de altura ingresada esta fuera de rango.'     + "\n")
        archi0.write('- Revise y corrija la opcion ingresada en la hoja [Modelo Altura] del archivo de parcelas.'   +"\n")
        archi0.write('- En este proceso se asigno la opcion 8, y con este valor se ejecutara el trozador.' +"\n")
        archi0.write('- La Opcion 8 selecciona el modelo de mejor correlacion entre :' + "\n")
        archi0.write('         1) H = a + b*DAP             ' + "\n") 
        archi0.write('         2) H = a + b*exp(-0.05*DAP)  ' + "\n")
        archi0.write('         3) H = a + b*ln(DAP)         ' + "\n" + "\n")   
        
    if err_modeloH == 2 :
        archi0.write('OPCION DE ALTURA : 9** (Parcelas Permanentes).' + "\n")
        archi0.write('- (**) La opcion de altura ingresada 9 tiene problemas.'  + "\n")
        archi0.write('- La opcion 9, es para parcelas permanentes y requiere que el 100% de los arboles tengan alturas.'+"\n")
        archi0.write('- Sin embargo el archivo de parcelas procesado tiene '+str(kk3)+' arbol(es) sin altura.'+"\n")
        archi0.write('- Segun lo expuesto se asigno la opcion 8, y con este valor se ejecutara el trozador.'+"\n")
        archi0.write('- Si desea la opcion de altura 9 debe ingresar las alturas faltantes en el archivo de parcelas.'+"\n")
        archi0.write('- Si no se dispone de alturas para todos los arboles, se recomienda procesar con la Opcion 8.'+"\n")
        archi0.write('- La Opcion 8 selecciona el modelo de mejor correlacion entre :' + "\n")
        archi0.write('         1) H = a + b*DAP             ' + "\n") 
        archi0.write('         2) H = a + b*exp(-0.05*DAP)  ' + "\n")
        archi0.write('         3) H = a + b*ln(DAP)         ' + "\n" + "\n")

    if err_modeloH == 3 :
        archi0.write('OPCION DE ALTURA : 9 (No hay estimacion de alturas).' + "\n")
        archi0.write('- La opcion 9, no genera ningun modelo de altura.'    + "\n") 
        archi0.write('- Normalmente se ocupa para Parcelas Permanentes.'    + "\n")
        archi0.write('- Todos los arboles tienen alturas reales.'          + "\n" + "\n") 
    #--------------------------------------------------------------------------------------------------------

    archi0.write('RANGOS DE VALIDACION DEFINIDOS'+"\n")
    archi0.write('- DAP-cm   (min-max)      : ' + str(dap_min)            + ' - ' + str(dap_max)       + "\n")
    archi0.write('- Altura-m (min-max)      : ' + str(ht_min)             + ' - ' + str(ht_max)        + "\n")
    archi0.write('- HPoda-m  (min-max)      : ' + str(hpoda_min_por)      + ' - ' + str(hpoda_max)     + "\n")
    archi0.write('- HPoda-%  (min-max)      : ' + str(hpoda_min)          + ' - ' + str(hpoda_max_por) + "\n")
    archi0.write('- Coef-Esbeltez (min-max) : ' + str(co_esb_min)    + ' - ' + str(co_esb_max)    + "\n" + "\n")

    # Ajusta el ancho de impresion de las columnas del esquema de trozado para
    # imprimir el archivo :
    # "(0)-Parametros del proceso_[   <nombre del archivo de parcela>   ].txt

    # zp1=str(p1)+(23-len(str(p1)))*' ' esta instruccion le suma blancos a una columna variable para formatear la salida.

    zp1=str(PP[0])+(23-len(str(PP[0])))*' '
    zp2=str(PP[1])+(23-len(str(PP[1])))*' '
    zp3=str(PP[2])+(23-len(str(PP[2])))*' '
    zp4=str(PP[3])+(23-len(str(PP[3])))*' '
    zp5=str(PP[4])+(23-len(str(PP[4])))*' '
    zp6=str(PP[5])+(23-len(str(PP[5])))*' '
    zp7=str(PP[6])+(23-len(str(PP[6])))*' '
    zp8=str(PP[7])+(23-len(str(PP[7])))*' '
    zp9=str(PP[8])+(23-len(str(PP[8])))*' '
    zp10=str(PP[9])+(23-len(str(PP[9])))*' '

    zd1="{:4.1f}".format(DD[0]) # Diametro Troza
    zd2="{:4.1f}".format(DD[1])
    zd3="{:4.1f}".format(DD[2])
    zd4="{:4.1f}".format(DD[3])
    zd5="{:4.1f}".format(DD[4])
    zd6="{:4.1f}".format(DD[5])
    zd7="{:4.1f}".format(DD[6])
    zd8="{:4.1f}".format(DD[7])
    zd9="{:4.1f}".format(DD[8])
    zd10="{:4.1f}".format(DD[9])

    zl1="{:8.2f}".format(LL[0]) # Largo Troza
    zl2="{:8.2f}".format(LL[1])
    zl3="{:8.2f}".format(LL[2])
    zl4="{:8.2f}".format(LL[3])
    zl5="{:8.2f}".format(LL[4])
    zl6="{:8.2f}".format(LL[5])
    zl7="{:8.2f}".format(LL[6])
    zl8="{:8.2f}".format(LL[7])
    zl9="{:8.2f}".format(LL[8])
    zl10="{:8.2f}".format(LL[9])

    zh1="{:5.0f}".format(h1)    # Sobrelargo Troza
    zh2="{:5.0f}".format(h2)
    zh3="{:5.0f}".format(h3)
    zh4="{:5.0f}".format(h4)
    zh5="{:5.0f}".format(h5)
    zh6="{:5.0f}".format(h6)    
    zh7="{:5.0f}".format(h7)
    zh8="{:5.0f}".format(h8)
    zh9="{:5.0f}".format(h9)
    zh10="{:5.0f}".format(h10)

    zF1="{:8.2f}".format(F1) # Factor de Volumen
    zF2="{:8.2f}".format(F2)
    zF3="{:8.2f}".format(F3)
    zF4="{:8.2f}".format(F4)
    zF5="{:8.2f}".format(F5)
    zF6="{:8.2f}".format(F6)
    zF7="{:8.2f}".format(F7)
    zF8="{:8.2f}".format(F8)
    zF9="{:8.2f}".format(F9)
    zF10="{:8.2f}".format(F10)

    zq1=str(q1)+(1-len(str(q1)))*' ' # Calidad de trozado 1
    zq2=str(q2)+(1-len(str(q2)))*' '
    zq3=str(q3)+(1-len(str(q3)))*' '
    zq4=str(q4)+(1-len(str(q4)))*' '
    zq5=str(q5)+(1-len(str(q5)))*' '
    zq6=str(q6)+(1-len(str(q6)))*' '
    zq7=str(q7)+(1-len(str(q7)))*' '
    zq8=str(q8)+(1-len(str(q8)))*' '
    zq9=str(q9)+(1-len(str(q9)))*' '
    zq10=str(q10)+(1-len(str(q10)))*' '

    zqq1=str(qq1)+(5-len(str(qq1)))*' '  # Calidad de trozado 2
    zqq2=str(qq2)+(5-len(str(qq2)))*' '
    zqq3=str(qq3)+(5-len(str(qq3)))*' '
    zqq4=str(qq4)+(5-len(str(qq4)))*' '
    zqq5=str(qq5)+(5-len(str(qq5)))*' '
    zqq6=str(qq6)+(5-len(str(qq6)))*' '
    zqq7=str(qq7)+(5-len(str(qq7)))*' '
    zqq8=str(qq8)+(5-len(str(qq8)))*' '
    zqq9=str(qq9)+(5-len(str(qq9)))*' '
    zqq10=str(qq10)+(5-len(str(qq10)))*' '

    zpo1=str(po1)+(5-len(str(po1)))*' ' # Ejecucion de poda
    zpo2=str(po2)+(5-len(str(po2)))*' '
    zpo3=str(po3)+(5-len(str(po3)))*' '
    zpo4=str(po4)+(5-len(str(po4)))*' '
    zpo5=str(po5)+(5-len(str(po5)))*' '
    zpo6=str(po6)+(5-len(str(po6)))*' '
    zpo7=str(po7)+(5-len(str(po7)))*' '
    zpo8=str(po8)+(5-len(str(po8)))*' '
    zpo9=str(po9)+(5-len(str(po9)))*' '
    zpo10=str(po10)+(5-len(str(po10)))*' '

    zv1=str(v1)  + (5-len(str(v1)))*' '  # 'm3' o 'JAS?
    zv2=str(v2)  + (5-len(str(v2)))*' '
    zv3=str(v3)  + (5-len(str(v3)))*' '
    zv4=str(v4)  + (5-len(str(v4)))*' '
    zv5=str(v5)  + (5-len(str(v5)))*' '
    zv6=str(v6)  + (5-len(str(v6)))*' '
    zv7=str(v7)  + (5-len(str(v7)))*' '
    zv8=str(v8)  + (5-len(str(v8)))*' '
    zv9=str(v9)  + (5-len(str(v9)))*' '
    zv10=str(v10)+ (5-len(str(v10)))*' '

    archi0.write('ESQUEMA DE TROZADO'+"\n")
    archi0.write('- Altura de Tocon (cm)         : ' + str(htocon) + "\n")
    archi0.write('- Ancho de corte  (cm)         : ' + str(ancho)  + "\n")
    archi0.write('- Diametro de Utilizacion (cm) : ' + str(dut)    + "\n" + "\n")

    # Escribe esto en el archivo txt de parametros
    archi0.write('*****************************************************************************' + "\n")
    archi0.write('PRODUCTOS DEFINIDOS   ' + '(** N° de productos validos : ' + str(indice) + ' ** )'+ "\n")
    archi0.write('*****************************************************************************' + "\n")
    archi0.write('N° PRODUCTO------------ Diametro Largo SobreL Q1-Q2 Poda Volumen Factor_VOL  ' + "\n")
    archi0.write('*****************************************************************************' + "\n")
    archi0.write(' 1 '+ str(zp1)+str(zd1)+str(zl1)+str(zh1)+'    '+str(zq1)+'-'+str(zqq1)+str(zpo1)+str(zv1)+str(zF1)+"\n")             
    archi0.write(' 2 '+ str(zp2)+str(zd2)+str(zl2)+str(zh2)+'    '+str(zq2)+'-'+str(zqq2)+str(zpo2)+str(zv2)+str(zF2)+"\n")    
    archi0.write(' 3 '+ str(zp3)+str(zd3)+str(zl3)+str(zh3)+'    '+str(zq3)+'-'+str(zqq3)+str(zpo3)+str(zv3)+str(zF3)+"\n")    
    archi0.write(' 4 '+ str(zp4)+str(zd4)+str(zl4)+str(zh4)+'    '+str(zq4)+'-'+str(zqq4)+str(zpo4)+str(zv4)+str(zF4)+"\n")    
    archi0.write(' 5 '+ str(zp5)+str(zd5)+str(zl5)+str(zh5)+'    '+str(zq5)+'-'+str(zqq5)+str(zpo5)+str(zv5)+str(zF5)+"\n")    
    archi0.write(' 6 '+ str(zp6)+str(zd6)+str(zl6)+str(zh6)+'    '+str(zq6)+'-'+str(zqq6)+str(zpo6)+str(zv6)+str(zF6)+"\n")    
    archi0.write(' 7 '+ str(zp7)+str(zd7)+str(zl7)+str(zh7)+'    '+str(zq7)+'-'+str(zqq7)+str(zpo7)+str(zv7)+str(zF7)+"\n")    
    archi0.write(' 8 '+ str(zp8)+str(zd8)+str(zl8)+str(zh8)+'    '+str(zq8)+'-'+str(zqq8)+str(zpo8)+str(zv8)+str(zF8)+"\n") 
    archi0.write(' 9 '+ str(zp9)+str(zd9)+str(zl9)+str(zh9)+'    '+str(zq9)+'-'+str(zqq9)+str(zpo9)+str(zv9)+str(zF9)+"\n")    
    archi0.write('10 '+ str(zp10)+str(zd10)+str(zl10)+str(zh10)+'    '+str(zq10)+'-'+str(zqq10)+str(zpo10)+\
                str(zv10)+str(zF10) + "\n")
    archi0.write('*****************************************************************************' + "\n")

    archi0.write('(Revise muy bien la logica del esquema de trozado, especialmente los '+\
                'Diametros de Utilizacion y Largos de trozado). ' + "\n")
    archi0.write('(Si el nombre de producto aparece con "-----", se debe a que se digito '+\
                'en blanco, o el Diametro de trozado y/o el ' + "\n"+ ' Largo de la troza es 0).' + "\n" + "\n")

    # Escribe modelo de ahusamiento y sus coeficientes
        
    if id_modelo == 1:
        archi0.write('MODELO DE AHUSAMIENTO : Bruce y Schumacher'+"\n")
        archi0.write('- Id modelo Ahusamiento : ' + str(id_modelo) +  "\n")
        modelo='Bruce'
    #    modelo='Bruce_y_Schumacher'
    if id_modelo == 2:
        archi0.write('MODELO DE AHUSAMIENTO : Kozac'               +  "\n")
        archi0.write('- Id modelo Ahusamiento : ' + str(id_modelo) +  "\n")   
        modelo='Kozak'
    if id_modelo == 3:
        archi0.write('MODELO DE AHUSAMIENTO : Modelo 1'            +  "\n")
        archi0.write('- Id modelo Ahusamiento : ' + str(id_modelo) +  "\n")   
        modelo='Modelo_1'
        
    archi0.write('- Especie               : ' + str(especie)  + "\n")
    archi0.write('- Detalle del modelo    : ' + str(Detalle)  + "\n")
    archi0.write('- Coeficientes          : '+'( *** Revise muy bien que los coeficientes sean del modelo elegido *** )'+"\n")
    archi0.write('      b1 : ' + str("{:10.8f}".format(b1)) + "\n")
    archi0.write('      b2 : ' + str("{:10.8f}".format(b2)) + "\n")
    archi0.write('      b3 : ' + str("{:10.8f}".format(b3)) + "\n")
    archi0.write('      b4 : ' + str("{:10.8f}".format(b4)) + "\n")
    archi0.write('      b5 : ' + str("{:10.8f}".format(b5)) + "\n")
    archi0.write('      b6 : ' + str("{:10.8f}".format(b6)) + "\n")
    archi0.write('      b7 : ' + str("{:10.8f}".format(b7)) + "\n")
    archi0.write('      b8 : ' + str("{:10.8f}".format(b8)) + "\n"+ "\n")

    #Jaime
    # Escribe la evaluacion del modelo de ahusamiento.
    # id_modelo=1 - Bruce y Schumacher
    # id_modelo=2 - Modelo 1
    # id_modelo=3 - Kozac
    dap0=5; hh0= 5; dap1=10; hh1=10; dap2=20; hh2=20; dap3=30; hh3=30; dap4=40; hh4=40; dap5=50; hh5=50; dap6=60; hh6=60

    archi0.write('EVALUACION DEL MODELO DE AHUSAMIENTO PARA DISTINTOS DAPs y ALTURAS' + "\n")
    archi0.write('- Esta es una evaluacion del modelo de ahusamiento seleccionado para distintos DAPs y alturas en que se'+"\n")
    archi0.write('  evalua el DAP sin corteza a la altura del DAP permitiendo determinar si entrega valores razonables.'+ "\n")
    archi0.write("\n" + '*** Revise muy bien que los coeficientes sean del modelo elegido ***' + "\n")
    archi0.write('- Muchas veces los modelos de ahusamiento se ocupan con datos que estan fuera de los rangos' + "\n")
    archi0.write('  con que el modelo fue construido.' + "\n"+ "\n")
    archi0.write('------------------------------------------' + "\n")
    archi0.write('Id-Modelo DAPc/c Altura(m)  DAPs/c (est)'   + "\n")
    archi0.write('------------------------------------------' + "\n")

    dsc0=modelo_ahusa(b1,b2,b3,b4,b5,b6,b7,b8,dap0,hh0,id_modelo) # Evalua modelo de ahusamiento
    dsc1=modelo_ahusa(b1,b2,b3,b4,b5,b6,b7,b8,dap1,hh1,id_modelo)
    dsc2=modelo_ahusa(b1,b2,b3,b4,b5,b6,b7,b8,dap2,hh2,id_modelo)
    dsc3=modelo_ahusa(b1,b2,b3,b4,b5,b6,b7,b8,dap3,hh3,id_modelo)
    dsc4=modelo_ahusa(b1,b2,b3,b4,b5,b6,b7,b8,dap4,hh4,id_modelo)
    dsc5=modelo_ahusa(b1,b2,b3,b4,b5,b6,b7,b8,dap5,hh5,id_modelo)
    dsc6=modelo_ahusa(b1,b2,b3,b4,b5,b6,b7,b8,dap6,hh6,id_modelo)

    im=id_modelo

    e0=''
    e1=''
    e2='' 
    e3='' 
    e4='' 
    e5='' 
    e6=''
    label=0

    if(dsc0 - 5  > 2) : e0='*'
    if(dsc1 - 10 > 3) : e1='*'
    if(dsc2 - 20 > 3) : e2='*' 
    if(dsc3 - 30 > 3) : e3='*' 
    if(dsc4 - 40 > 4) : e4='*' 
    if(dsc5 - 50 > 5) : e5='*' 
    if(dsc6 - 60 > 5) : e6='*'
        
    if e0=='*' or e1=='*' or e2=='*' or e3=='*' or e4=='*' or e5=='*' or e6=='*': label=1

    # Escribe evaluac del modelo de ahusa en el archivo de PARAM
    archi0.write("     "+str(im)+str("{:9.1f}".format(dap0))+str("{:9.1f}".format(hh0))+str("{:11.1f}".format(dsc0))+e0+"\n")
    archi0.write("     "+str(im)+str("{:9.1f}".format(dap1))+str("{:9.1f}".format(hh1))+str("{:11.1f}".format(dsc1))+e1+"\n")
    archi0.write("     "+str(im)+str("{:9.1f}".format(dap2))+str("{:9.1f}".format(hh2))+str("{:11.1f}".format(dsc2))+e2+"\n")
    archi0.write("     "+str(im)+str("{:9.1f}".format(dap3))+str("{:9.1f}".format(hh3))+str("{:11.1f}".format(dsc3))+e3+"\n")
    archi0.write("     "+str(im)+str("{:9.1f}".format(dap4))+str("{:9.1f}".format(hh4))+str("{:11.1f}".format(dsc4))+e4+"\n")
    archi0.write("     "+str(im)+str("{:9.1f}".format(dap5))+str("{:9.1f}".format(hh5))+str("{:11.1f}".format(dsc5))+e5+"\n")
    archi0.write("     "+str(im)+str("{:9.1f}".format(dap6))+str("{:9.1f}".format(hh6))+str("{:11.1f}".format(dsc6))+e6+"\n")
    archi0.write('------------------------------------------' + "\n")

    if label==1 : 
    #    archi0.write('------------------------------------------' + "\n")
        archi0.write('(*) El modelo de ahusamiento tiene problemas.'+"\n")   
        archi0.write('- Por definicion: DAPsc < DAP c/c '+"\n")
        archi0.write('- Se recomienda revisar bien los coeficientes del modelo antes de correr el trozador.'+"\n")
        archi0.write('- DAPsc: DAP sin corteza estimado por el modelo (cm).' + "\n") 
        archi0.write('- DAPcc: DAP con corteza (cm).' + "\n") 
        
    archi0.close() # Cierra archivo de parametros

    #-------------------------------------------------------------------------------------------------------
    # ESCRIBE ARCHIVOS DE PARAMETROS CON VALORES DE ENTRADA AL TROZADOR
    #-------------------------------------------------------------------------------------------------------
    # ---- Archivo con el modelo de altura modeloH ----
    ###archi7=open(path3+'Parcelas_Input_Modelo_H.txt',"w")  # Archivo txt de coeficientes de ahusamiento
    ###archi7.write('Modelo de Altura Seleccionado (Valor entre 1 y 9)'+'\n')
    ###archi7.write('Valor='+str(modeloH1) )
    ###archi7.close() # Cierra archivo 'Parcelas_Input_Modelo_H.txt'

    if fortran == 'si':
        archi8=open(path3+'Esquema_Trozado.txt',"w")  # Archivo txt de coeficientes de ahusamiento
        archi8.write('Ancho_Corte' +  ',' + str(round(ancho)) + '\n' )

        archi8.write('Tocon'+','+str(htocon/100)+','+str(dut)+','+'0'+','+'0'+','+'m3'+','+'0'+','+'0'+'\n')

        if NP[0]==1 :archi8.write(str(p1)+','+str(l1)+','+str(d1)+','+str(h1)+','+'1'+','+str(v1)+','+str(qq1)+','+str(po1)+'\n')
        if NP[1]==1 :archi8.write(str(p2)+','+str(l2)+','+str(d2)+','+str(h2)+','+'2'+','+str(v2)+','+str(qq2)+','+str(po2)+'\n')
        if NP[2]==1 :archi8.write(str(p3)+','+str(l3)+','+str(d3)+','+str(h3)+','+'3'+','+str(v3)+','+str(qq3)+','+str(po3)+'\n')
        if NP[3]==1 :archi8.write(str(p4)+','+str(l4)+','+str(d4)+','+str(h4)+','+'4'+','+str(v4)+','+str(qq4)+','+str(po4)+'\n')
        if NP[4]==1 :archi8.write(str(p5)+','+str(l5)+','+str(d5)+','+str(h5)+','+'5'+','+str(v5)+','+str(qq5)+','+str(po5)+'\n')
        if NP[5]==1 :archi8.write(str(p6)+','+str(l6)+','+str(d6)+','+str(h6)+','+'6'+','+str(v6)+','+str(qq6)+','+str(po6)+'\n')
        if NP[6]==1 :archi8.write(str(p7)+','+str(l7)+','+str(d7)+','+str(h7)+','+'7'+','+str(v7)+','+str(qq7)+','+str(po7)+'\n')
        if NP[7]==1 :archi8.write(str(p8)+','+str(l8)+','+str(d8)+','+str(h8)+','+'8'+','+str(v8)+','+str(qq8)+','+str(po8)+'\n')
        if NP[8]==1 :archi8.write(str(p9)+','+str(l9)+','+str(d9)+','+str(h9)+','+'9'+','+str(v9)+','+str(qq9)+','+str(po9)+'\n')         
        if NP[9]==1 :archi8.write(str(p10)+','+str(l10)+','+str(d10)+','+str(h10)+','+'10'+','+str(v10)+','+str(qq10)+','+
                                str(po10)+'\n')

        archi8.close() # Cierra archivo 'Esquema_Trozado.txt'

    #-------------------------------------------------------------------------------------------------------
    # ESCRIBE Archivo de coeficientes del modelo de ahusamiento ----
    #-------------------------------------------------------------------------------------------------------
    if fortran =='si':
        archi9=open(path3+'Coeficientes.txt',"w")  # Archivo txt de coeficientes de ahusamiento
        b9=0.0
        b10=0.0

        archi9.write(str(id_modelo)+','+str(Detalle)+','+str(modelo)+','+str(especie)+','+','+str(b1)+','+str(b2)+','+\
                    str(b3)+','+str(b4)+','+str(b5)+','+str(b6)+','+str(b7)+','+str(b8)+','+str(b9)+','+str(b10))
        archi9.close() # Cierra archivo 'Coeficientes.txt'

    # VALIDA RANGOS DE LOS PARAMETROS DE LAS PARCELAS DE TERRENO

    i=1
    count=2

    try: 
        
        while count < nreg+1:   # nreg: Numero de arboles
                i=i+1
                count = count+1
                DAP   = df_P1['L'+str(i)].value           
                Ht    = df_P1['M'+str(i)].value   
                Hpoda = df_P1['N'+str(i)].value
                Marca = df_P1['O'+str(i)].value
                Cali1 = df_P1['P'+str(i)].value # Calidad 1 de los datos de las parcelas
                Cali2 = df_P1['R'+str(i)].value # Calidad 2 de los datos de las parcelas
                H1    = df_P1['Q'+str(i)].value
                Fecha1= df_P1['B'+str(i)].value
    #            Fecha2= df_P1['B'+str(i+1)].value 
                Clave1= df_P1['AK'+str(i)].value 
                Clave2= df_P1['AK'+str(i+1)].value 

                if (Ht > 0 and DAP > 0):
                    Co_esb= Ht/DAP
                else:
                    Co_esb=0  

                if (Hpoda != 0 and Ht != 0):
                    Hpoda_por=Hpoda/Ht*100
                else:
                    Hpoda_por=0  

    #-----------------------------------------------------------------------------------------------------------
    # VALIDA SI FUERON BIEN INGRESADOS LOS RANGOS DE VALIDACION DEL ARCHIVO DE PARCELAS
    #-----------------------------------------------------------------------------------------------------------
        # DAP
                if (DAP <dap_min or DAP > dap_max):
                    df_P1['L'+str(i)].fill = PatternFill(start_color='FFFF66', fill_type = 'solid') # amarillo
                    df_P1['L'+str(i)].font = Font(bold=False,italic=True,color='FF0000') # rojo+bold)
        # ALTURA
                if ((Ht <ht_min or Ht > ht_max) and Ht != 0) :
                    df_P1['M'+str(i)].fill = PatternFill(start_color='FFFF66', fill_type = 'solid') # amarillo
                    df_P1['M'+str(i)].font = Font(bold=False,italic=True,color='FF0000') # rojo+bold
        # ALTURA PODA
                if ( Hpoda < hpoda_min or Hpoda > hpoda_max ) :
                    df_P1['N'+str(i)].fill = PatternFill(start_color='FFFF66', fill_type = 'solid') # amarillo
                    df_P1['N'+str(i)].font = Font(bold=False,italic=True,color='FF0000') # rojo+bold
        # % ALTURA DE PODA 
                if (( Hpoda_por < hpoda_min_por or Hpoda_por > hpoda_max_por) and Ht != 0) :
                    df_P1['N'+str(i)].fill = PatternFill(start_color='CCFF99', fill_type = 'solid') # verde palido
                    df_P1['N'+str(i)].font = Font(bold=False,italic=True) # negro+bold

                    df_P1['M'+str(i)].fill = PatternFill(start_color='CCFF99', fill_type = 'solid') # verde palido
                    df_P1['M'+str(i)].font = Font(bold=False,italic=True) # negro+bold
        # CALIDADES 1-9 (CALIDAD 1 DE LA PLANILLA DE PARCELAS, NO DE LA HOJA VALIDACION ).
                if (Cali1 is None or Cali1 < cali_min or Cali1 > cali_max ):           
                    df_P1['P'+str(i)].fill = PatternFill(start_color='FFFF66', fill_type = 'solid') # amarillo
                    df_P1['P'+str(i)].font = Font(bold=False,italic=True,color='FF0000')            # rojo+bold
                    cierre4 = 1
        # COEFICIENTE DE ESBELTEZ
                if ((Co_esb < co_esb_min or Co_esb > co_esb_max) and Ht != 0):
                    df_P1['M'+str(i)].fill = PatternFill(start_color='00CC00', fill_type = 'solid') # verde
                    df_P1['M'+str(i)].font = Font(bold=False,italic=True) # negro+bold

                    df_P1['L'+str(i)].fill = PatternFill(start_color='00CC00', fill_type = 'solid') # verde
                    df_P1['L'+str(i)].font = Font(bold=False,italic=True) # negro+bold
        # MARCA DE RALEO
                if (Marca != 0 and Marca != 1 and Marca != '-' and Marca is not None):
                    df_P1['O'+str(i)].fill = PatternFill(start_color='FFFF66', fill_type = 'solid') # amarillo
                    df_P1['O'+str(i)].font = Font(bold=False,italic=True,color='FF0000') # rojo+bold
                    cierre3 = 1
        # VALIDACION DE LA CALIDAD 2
                if (Cali2 is None and H1 is not None):
                    df_P1['R'+str(i)].fill = PatternFill(start_color='FFFF66', fill_type = 'solid') # amarillo
                    df_P1['R'+str(i)].font = Font(bold=False,italic=True,color='FF0000') # rojo+bold
        # VALIDACION DE LA FECHA
    #            if  Fecha1 != Fecha2 and Clave1==Clave2:
    #                df_P1['B'+str(i)].fill = PatternFill(start_color='FFFF66', fill_type = 'solid') # amarillo
    #                df_P1['B'+str(i)].font = Font(bold=False,italic=True,color='FF0000') # rojo+bold
    except:       
            sys.exit('       *** PROGRAMA ABORTADO POR PROBLEMAS EN LA VALIDACION DE RANGOS - ERROR MALO SIN SENTIDO ***') 
    
    if cierre3 == 1:
        
        if fortran == 'no':
            borra1() # Borra estos archivos'Coeficientes.txt','Esquema_Trozado.txt','Parcelas_Input_Modelo_H.txt'
        
        borra0()  # Borra archivos de paso : zz-paso1.xlsx, zz-paso2.xlsx, zz-paso1.csv'

        archi1.write('(20) ERROR - *** ERROR EN LA VALIDACION DE LA MARCA DE RALEOS ***' + "\n") 
        archi1.write("                  - Opciones posibles de la columna O (Marca) : 0 o 1 " + "\n")
        archi1.write("                  - Identifique los valores distintos de 0 o 1 de la "  + "\n")
        archi1.write("                    hoja [Inventario] del archivo de parcelas : "+arch_parcelas1 + "\n" + "\n")
        archi1.write("                  - Todos los datos de marca de raleos deben estar ingresados. "+ "\n") 
        archi1.write('              *** PROGRAMA ABORTADO *** - Revise reporte de errores' + '\n' + '\n')
        archi1.close() 
        #directory_to_zip = path2
        directory_to_zip = path3
        output_filename = path3
        output_filename2 = path5

        # Create the zip file
        shutil.make_archive(output_filename, 'zip', directory_to_zip)

        # Verificar si la ruta termina en '/' y eliminarlo
        if output_filename.endswith('/'):
            output_filename = output_filename[:-1]

        if output_filename2.endswith('/'):
            output_filename2 = output_filename2[:-1]

        os.remove(temp_dir + '.zip')
        shutil.rmtree(temp_dir)     
        shutil.copy(output_filename+'.zip', output_filename2+'_SV_.zip')
        sys.exit('\n' + '       *** PROGRAMA ABORTADO POR PROBLEMAS EN LA MARCA DE RALEOS (20) ***') 

    if cierre4 == 1:
        archi1.write('(20) ERROR - *** ERROR EN LA VALIDACION DE LA CALIDAD 1 (columna P) ***' + "\n") 
        archi1.write("                  - El rango de valores de calidad va entre 1-9."+"\n")
        archi1.write("                  - Revise la columna P (Calidad 1) de la hoja [Inventario] + "\
                    'del archivo de parcelas : ' + arch_parcelas1 + "\n")
        archi1.write('             *** PROGRAMA ABORTADO *** - Revise reporte de errores' + '\n' + '\n')
        archi1.close() 
        
        if fortran=='no': borra1() #Borra estos archs 'Coeficientes.txt','Esquema_Trozado.txt','Parcelas_Input_Modelo_H.txt' 
        borra0()  # Borra archivos de paso : zz-paso1.xlsx, zz-paso2.xlsx, zz-paso1.csv'
        #directory_to_zip = path2
        directory_to_zip = path3
        output_filename = path3
        output_filename2 = path5

        # Create the zip file
        shutil.make_archive(output_filename, 'zip', directory_to_zip)

        # Verificar si la ruta termina en '/' y eliminarlo
        if output_filename.endswith('/'):
            output_filename = output_filename[:-1]

        if output_filename2.endswith('/'):
            output_filename2 = output_filename2[:-1]

        os.remove(temp_dir + '.zip')
        shutil.rmtree(temp_dir)    
        shutil.copy(output_filename+'.zip', output_filename2+'_SV_.zip')
        sys.exit('       *** PROGRAMA ABORTADO POR PROBLEMAS EN LA PRIMERA CALIDAD DE TROZA (20) ***') 

    archi1=open(archivo_v + ".txt","a")
    #---------------------------------------------------------------            
    if cierre0==0 :   # Cierre0=0 - Chequeo de parcelas con mas de una fecha.
        archi1.write('(21) OK - *** TODAS LAS PARCELAS FUERON REALIZADAS EN EL MISMO DIA ***'+'\n'+'\n')  

    #---------------------------------------------------------------            
    if cierre0==1:    # Cierre0=1 - Hay parcelas que tienen mas de una fecha de colecta de datos.
        archi1.write('(21) ERROR - *** HAY PARCELAS QUE FUERON REALIZADAS EN MAS DE UN DIA ***'+'\n')  
        archi1.write('          - Revise la columna [Fecha-Inv] de la planilla Excel.'          + '\n')
        archi1.write('          - Una parcela solo puede tener una fecha de toma de datos.'     + '\n')
        archi1.write('          - Numero de Parcelas reales                                : '+str(n_parc1) + '\n')
        archi1.write('          - Numero de Parcelas con mas de una fecha de toma de datos : '+str(n_dias) + '\n' + '\n')

    #------------------------------------------------------------------------------------            
    if cierre1==0 :   # Cierre1=0 - Parcelas con tamaño de tamaño de parcela OK
        archi1.write('(22) OK - *** CHEQUEO DE SUPERFICIES DE PARCELAS ***'+'\n'+'\n')  

    #------------------------------------------------------------------------------------            
    if cierre1==1:    # Cierre1=1 - Hay parcelas que tienen mas de un tamaño de parcela
        archi1.write('(22) ERROR - *** HAY PARCELAS QUE TIENEN MAS DE UN VALOR DE SUPERFICIE DE PARCELA ***'+'\n')  
        archi1.write('          - Revise la columna [Sup-Parc] de la planilla Excel.'     + '\n')
        archi1.write('          - Numero de Parcelas reales                          : '+str(n_parc1)  + '\n')
        archi1.write('          - Numero de Parcelas con mas de un tamaño de parcela : '+str(m2_parc) + '\n' + '\n')

    #--- ERROR DEBIDO A QUE AL MENOS HAY UN RODAL SIN DATOS DE ALTURA---------------------------------------------            
    if cierre5==0 : 
        archi1.write('(23) OK - *** CHEQUEO DE NUMERO MINIMO DE ALTURAS MEDIDAS POR RODAL ***'+'\n'+'\n')  

    #------------------------------------------------------------------------------------            
    if cierre5==1: 
        archi1.write('(23) ERROR - *** HAY UNO O MAS RODALES QUE NO TIENE ALTURAS ***'+'\n')  
        archi1.write('           - Identifique los rodales que no tienen alturas medidas.'     + '\n')
        archi1.write('           - Un modelo de regresion requiere al menos 2 pares de datos.' + '\n' + '\n')
        
        archi1.write('           - *** ERROR EN LA DIGITACION DE LOS VALORES DE LA CLAVE DE RODAL ***'+'\n')  
        archi1.write('           - Este error se produce tambien cuando hay problemas de digitacion en las siguientes'+'\n')
        archi1.write('             variables y se crean rodales inexistentes con unos pocos registros sin datos de alturas.'\
                    + '\n')
        archi1.write('             Variables a revisar : (Hoja [Inventario] del archivo de parcelas)'  + '\n')
        archi1.write('             - N_Inv       : Numero de inventario.' + '\n')
        archi1.write('             - Predio   (*): Nombre de predio.'     + '\n')
        archi1.write('             - Id_Predio(*): Codigo de predio.'     + '\n')
        archi1.write('             - Rodal    (*): Numero de rodal.'      + '\n')
        archi1.write('             - Spp      (*): Especie.'              + '\n')
        archi1.write('             - Apla     (*): Año de plantacion.'    + '\n')
        archi1.write('             - Edad INV (*): Edad de Inventario.'   + '\n' + '\n')

    # VALIDA LAS CALIDADES DE LOS ARBOLES

    cali_num= calidades()

    if cali_num > 0 : # Hay errores de calidades
        archi1.write('(30) ERROR - *** HAY UNO O MAS ARBOLES CON PROBLEMAS EN LA CALIFICACION DE CALIDADES ***'+'\n')  
        archi1.write('           - Revise y corrija el archivo : "(5)-Reporte Validacion_Calidades.xlsx".' + '\n')
        archi1.write('           - N° registros con inconsistencias en la calificacion de calidad : ' + str(cali_num)+'\n')
        archi1.write('           - Si tiene dudas revise las "Reglas de clasificacion de calidades de arboles".'+'\n'+'\n')

    else:
        archi1.write('(30) OK - *** VALIDACION CALIFICACION DE CALIDADES DE LOS ARBOLES ***'+'\n'+'\n')  

    # DETERMINA SI HAY ARBOLES REPETIDOS A NIVEL DE PARCELA

    if dif_arb > 0 : # Hay errores de calidades
        archi1.write('(31) ADVERTENCIA'+'\n')
        archi1.write('          *** HAY NUMEROS DE ARBOLES REPETIDOS EN LAS PARCELAS ***'+'\n')
        archi1.write('              - Se detectaron ' + str(dif_arb) + ' arbol(es) repetido(s).' + '\n')
        archi1.write('              - Esto puede significar lo siguiente :' + '\n')
        archi1.write('                * Hay arboles que son de monte bajo.'+'\n')
        archi1.write('                * Si no hay arboles de monte bajo se trataria de arboles repetidos debido a ,'+'\n')
        archi1.write('                  problemas de digitacion.' + '\n')
        archi1.write('                * Arboles repetidos no afectan al proceso, excepto pertenezcan a otras parcelas.' + '\n'+ '\n')

    else:
        archi1.write('(31) OK - *** NO HAY NUMEROS DE ARBOLES REPETIDOS EN LAS PARCELAS ***'+'\n'+'\n')  

    #---------------------------------------------------------------            
    if cierre2==0: # Cierre2=0 El numero de rodales esta ok, es decir no hay mas de 99 rodales.
        archi1.write('(32) *** ESTADISTICAS GENERALES ***' + "\n" )  
        archi1.write('     (Este reporte es muy importante de revisar porque permite chequear'\
                    +' inconsistencias en la digitacion  de datos).' + "\n" + "\n") 
        archi1.write('        - Numero de Inventarios         : '+str(n_inv)  + "\n")
        archi1.write('        - Numero de Nombres Predios (=) : '+str(n_pred) + "\n")
        archi1.write('        - Numero de Codigos predios (=) : '+str(n_id)   + ' (El N° de Nombres de Predios '\
                    + ' SIEMPRE de ser igual al N° de Codigos de Predios.)'  + "\n")
        archi1.write('        - Numero de Especies            : '+str(n_spp)  + "\n")
        archi1.write('        - Numero de Años de Plantacion  : '+str(n_apla) + "\n")
        archi1.write('        - Numero de Edades              : '+str(n_edad) + "\n")  
        archi1.write('        - Numero de Marcas de Raleo     : '+str(n_marca)+ \
                    ' (El N° de marcas de raleo puede ser 1 o 2)'"\n"+ "\n") 
        
        archi1.write('        - Superficie minima de parcela (m2) : '+str(min(df21['Sup-Parc'])) + "\n")
        archi1.write('        - Superficie maxima de parcela (m2) : '+str(max(df21['Sup-Parc'])) + "\n"+ "\n")
        
        if n_rod > 1000:
            warning_rod='(** ADVERTENCIA ** - EL MODULO DE TROZADO PROCESA HASTA 1.000 RODALES )'
        else:
            warning_rod=''
        archi1.write('        - Numero de Rodales : '+str(n_rod1)  + "     " + warning_rod + "\n")
        
        archi1.write('        - Numero de Parcelas: '+str(n_parc1) + "\n") 
        archi1.write('        - Numero de Arboles : '+str(n_arb)   + "\n"+ "\n")    

        archi1.write('        - Numero de Coord-X (=): '+str(n_utm_x) + "\n") 
        archi1.write('        - Numero de Coord-Y (=): '+str(n_utm_y) + "\n")
        archi1.write('        - Numero de Parcelas(=): '+str(n_parc1) + "\n")
        if n_utm_x or n_utm_y != n_parc :
            archi1.write('          (*) Hay incosistencias entre el N° de parcelas y el N° de coordenadas X e Y.'+'\n')
            archi1.write('              Si le interesa graficar la distribucion de las parcelas,'+ '\n')
            archi1.write('              el N° de coordenadas X e Y deben ser iguales al N° de parcelas.' + '\n')    
            archi1.write('              (El programa igualmente puede puede ejecutarse sin problema.).' + "\n" + "\n" )

    suma_cierre=cierre0+cierre1+cierre2+cierre3+cierre4+cierre5
    if suma_cierre==0 : label2=''     ; label1=' SIN ERRORES '
    if suma_cierre >0 :
        label2=' NO '
        label1=' CON ERRORES '
        
    archi1.write('************************** VALIDACION' + label1 + '*****************************' + '\n') 
    archi1.write('          *** El trozador de volumen' + label2 + ' puede ser ejecutado ***' + '\n') 
    archi1.write('********************************************************************************' + '\n'+ '\n') 

    # CIERRA ARCHIVO TXT DE ERRORES
    archi1.close() 

    #if cierre0 ==1 or cierre1 == 1 or cierre2 == 1 or cierre5 == 1 or  cali_num > 0 :
    if cierre0 ==1 or cierre1 == 1 or cierre2 == 1 or cierre5 == 1 :

        if fortran =='no':
    #        borra1() # Borra estos archivos'Coeficientes.txt','Esquema_Trozado.txt','Parcelas_Input_Modelo_H.txt'      
            borra0() # Borra archivos de paso : zz-paso1.xlsx, zz-paso2.xlsx, zz-paso1.csv'
        #directory_to_zip = path2
        directory_to_zip = path3
        output_filename = path3
        output_filename2 = path5

        # Create the zip file
        shutil.make_archive(output_filename, 'zip', directory_to_zip)

        # Verificar si la ruta termina en '/' y eliminarlo
        if output_filename.endswith('/'):
            output_filename = output_filename[:-1]

        if output_filename2.endswith('/'):
            output_filename2 = output_filename2[:-1]

        os.remove(temp_dir + '.zip')
        shutil.rmtree(temp_dir)    
        shutil.copy(output_filename+'.zip', output_filename2+'_SV_.zip')
        sys.exit('       *** PROGRAMA ABORTADO POR PROBLEMAS DE VALIDACION - Revise reporte de errores ***') 

    # Define ancho columnas y congela columnas
    df_P1.column_dimensions['B'].width = 20 # Ajusta columna DAP
    df_P1.column_dimensions['L'].width = 6 # Ajusta columna DAP
    df_P1.freeze_panes = 'B2'

    # ESCRIBE PLANILLA EXCEL CON LA VALIDACION DE LA HOJA "Inventario" + las hojas originales.
    #aa=path1+arch_parcelas1           # Archivo de parcelas en Excel
    #aa='(3)-'+arch_parcelas1           # Archivo de parcelas en Excel
    aa = arch_parcelas1           # Archivo de parcelas en Excel
    bb = os.path.splitext(aa)            # Separa el archivo en prefijo y extension
    c1 = bb[0]                           # nombre original del archivo de parcelas (prefijo)
    c2 = bb[1]                           # extension del archivo de parcela (xlsx)

    #name_file_xlsx = c1+'_Validado1'+c2
    name_file_xlsx = '(3)-Validacion_Rangos----------( ' + c1 + c2  
    name_file_csv  = c1+'.csv'           

    # Zoom de la planilla
    df_P1.sheet_view.zoomScale = 80

    ### Escribe en xlsx una copia del archivo original + la hoja "Inventario' validada
    ### Ejemplo: 'Plot_La Arena-Nitens-1787-Original'+'_validado.xlsx'

    # BORRA LAS HOJAS DE PARAMETROS QUE UNA VEZ USADAS NO SIRVEN PARA NADA - danita
    planilla.remove(planilla['General'])
    planilla.remove(planilla['Modelo Altura'])
    planilla.remove(planilla['Validacion'])
    planilla.remove(planilla['Esquema Trozado'])
    planilla.remove(planilla['Modelo Ahusamiento'])
    # Graba la planilla con la validacion de rangos
    planilla.save(path3+name_file_xlsx) 
    #planilla

    #header1=['N-Inv','Fecha-Inv','Predio','Id-Predio','Rodal','Spp','Apla','Edad INV','Sup-Parc']
    #header2=['Parcela','N-Arbol','DAP','Ht','Hpoda','Marca']
    #header3=['C1','h1-C1','C2','h2-C2','C3','h3-C3','C4','h4-C4','C5','Sanidad','Team']
    #header4=['Clave_Rodal','Clave_Parcela']
    #header5=['SLOPE','EXPO','UTM-N','UTM-E','DATA1','DATA2','DATA3','DATA4','DATA5'] 
    #header = header1+header2+header3+header4+header5

    # Lee solo la hoja Inventario de parcelas en formato Excel
    # df21 = pd.read_excel(path3+name_file_xlsx,'Inventario') # jj

    #df210 = pd.read_excel(path3+'zz-paso1.xlsx') # jj
    df210 = df22

    ##file = open(path3+name_file_xlsx) # jj
    ##file.close() # jj

    # Escribe en formato CSV el archivo de parcelas con la hoja "Inventario" Validada.
    #df210.to_csv(path3+name_file_csv, index=False, header=True, columns=header)
    df210.to_csv(path3+name_file_csv, index=False) 

    borra0()  # Borra archivos de paso : zz-paso1.xlsx, zz-paso2.xlsx, zz-paso1.csv'

    ahora = datetime.now()
    t_proc1 = ahora.strftime("%d-%m-%y %H:%M:%S")
    t_proc1= '2/5 Calyper_Validacion     : ' + t_proc1


    # In[ ]:





    # In[ ]:


    # Interrupcion por si hay errores  
    if (cierre0 == 1 or cierre1 == 1 or cierre2 == 1 or cierre3 == 1 or cierre5 == 1):
            archi1.close()
    #        sys.exit('*** PROBLEMAS DE VALIDACION *** (PROGRAMA ABORTADO - NO SE PUEDE EJECUTAR EL TROZADOR)')  

    # print('        Nº de arboles : '+ str(n_arb)  )
    # print('        Nº de parcelas: '+ str(n_parc) )
    # print('        Nº de rodales : '+ str(n_rod)  )
    # print('        Nº de predios : '+ str(n_pred) )


    # In[ ]:





    # In[ ]:


    #-----------------------------------------------------------------------------------------
    # CALIPER_Regres_v01 - AJUSTES MODELOS DE DAP-H - PROG2 - PP2
    #-----------------------------------------------------------------------------------------
    # Modelos de regresion DAP-H
    ahora = datetime.now()
    tt = ahora.strftime("%d-%m-%y %H:%M:%S")
    print(' (3/6) Generacion de los modelos de altura    ' + str(tt) )
    #-----------------------------------------------------------------------------------------

    # ARCHIVO DE ENTRADA
    # Parcelas de inventario copiadas a formato CSV y ya validadas por el PROG: Caliper1_Valida_xx
    # arch_parcelas0 : Nombre interno de archivo
    # file20         : arch_parcelas0.xlsx  ( Plot_La Arena-Nitens-1787.xlsx )
    # name_file_csv  : arch_parcelas0.csv   ( Plot_La Arena-Nitens-1787.csv  )

    # ARCHIVOS DE SALIDA  - estadigrafos en formato csv y xlsx
    # 'Parcelas_Output.txt' : Archivo de ingreso al trozador 
    # '(8)-Parcelas_Output.csv' : Idem anterior solo sirve para chequear los headers (se puede borrar)

    # file23='Coefs_Modelos_Altura.xlsx' : Planilla con los coeficientes de los 3 modelos para cada uno de los rodales.
    # file24='Coefs_Modelos_Altura.csv'  : idem anterior para graficar (archivo temporal, ?? se borra despues de procesar).

    # DIRECTORIOS
    # path1='C:\Calyper\Calyper_Valida\Parcelas_Inventario\\'      # Directorio entrada
    # path3='C:\Calyper\Calyper_Valida\Reportes\\'   # Directorio salida

    # Si batch=0
    # Directorio salida: C:\Calyper\Calyper_reportes

    # Si batch=1
    # Directorio salida: C:\Calyper\Calyper_reportes   + Nombre archivo Entrada + Fecha-Hora

    # ACCIONES DEL PROGRAMA
    # Solo .......................
    # Solo ......................

    #modeloH = int(input('Tipo de modelo \n'))
    # (1) y=a+b*x   (2) y=a+b*exp(-0.05*x)   (3) y=a+b*ln(x)   (4) Mejor R2 de (1),(2),(3) - Todas las alturas estimadas
    # (5) y=a+b*x   (6) y=a+b*exp(-0.05*x)   (7) y=a+b*ln(x)   (8) Mejor R2 de (5),(6),(7) - Alturas estimadas y reales
    # (9) Existe altura real para TODOS los arboles, no se ajusta ningun modelo

    # ARCHIVO DE INGRES0 - parcelas de inventario copiadas a formato CSV y ya validadas por el PROG: Caliper1
    #   file20 = 'Plot_La Arena-Nitens-1787.CSV'  -  El modeloH esta definido en el archivo de inventario
    file20 = name_file_csv  # Procesa ek archivo original de parcelas en formato *.CSV

    # ARCHIVOS DE SALIDA  - estadigrafos en formato csv y xlsx
    #'(8)-Parcelas_Output.csv'            # Archivo solo de chequeo con headers (se puede borrar)
    # file23='(3)-Coefs_Modelos_Altura.xlsx_'    # Archivo de salida con coefs de los 3 modelos para todos los rodales.

    # Archivo de salida con coefs de los 3 modelos para todos los rodales.
    file23='(4)-Coefs_Modelos_Altura------( '+ newdir + '.xlsx' 

    file24='(3)-Coefs_Modelos_Altura.csv'     # Archivo de paso para graficar ????

    #import pandas as pd
    import numpy as np
    from sklearn.metrics import r2_score
    import scipy
    from scipy.optimize import leastsq
    from matplotlib import pyplot as plt
    #from datetime import datetime

    # DEFINE MODELO POWER
    #def modelo_log(x,a0,a1):
    #    #a0 = 0
    #    return a0 + a1*np.log(x)

    #def modelo_residuales(p,x,y):    
    #    eval_x = modelo_log(x,p[0],p[1])
    #    pen = 0
    #    #if p[0] < 0:
        #    pen += 1000   
    #    if p[1] < 0:
    #        pen += 1000    
    #    return abs(y-modelo_log(x, p[0],p[1]))+pen

    # 1) H = b0 + b1*exp(-0.11*d)
    # 4) H = b0 + b1*exp(-0.07*d)
    # 2) H = b0 + b1/(d+10)
    # 3) H = exp(b0 + b1*d^(-0.5))

    def modelo_exp(x,a1,a2):
        return a1+a2*2.7182818284**(-0.05*x)

    # def modelo_exp(x,a1,a2):
    #     return a1*(x**a2)

    def modelo_residuales_exp(p,x,y):    
        eval_x = modelo_exp(x,p[0],p[1])
        return abs(y-eval_x)

    # LEE ARCHIVO DE INVENTARIOS YA VALIDADO
    df = pd.read_csv(path3+file20, low_memory=False)

    # Borra este archivo temporal de trabajo en formato csv que es idem al input de parcelas_validado
    os.remove(path3+name_file_csv) 

    n_df = len(df)
    df['H_100']=0

    # Prepara los datos para graficar
    df = df.sort_values(('Clave_Rodal'),ascending = [True]) # Ordena para que el n° de grafico coincida con la planilla

    rodales = list(df.Clave_Rodal.unique())

    parcelas = list(df.Clave_Parcela.unique())

    min_ht, max_ht = min(df[df.Ht>0].Ht),max(df.Ht)
    min_dap, max_dap = min(df.DAP),max(df.DAP)

    ahora = datetime.now()
    fecha = ahora.strftime("%d-%m-%y %H:%M:%S")

    # CALCULA EL NUMERO DE PARCELAS POR RODAL Y EL AREA BASAL - ( df: todos los datos---> 1.787 )
    # modeloH = int(input('Tipo de modelo \n'))
    df['Fact']=10000/df['Sup-Parc']       # Calcula el factor de expansion para la hectarea
    df['ABA'] = ( (math.pi)/4 ) * (df['DAP']/100)**2 * df['Fact']

    tt = df[['Clave_Rodal','Parcela']].drop_duplicates()
    t1 = tt.groupby(['Clave_Rodal']).size().reset_index(drop=False)
    t1.rename(columns={0:'NParc'},inplace=True)
    df = pd.merge(df,t1,on=['Clave_Rodal'],how='left')

    #df.columns = list(df)[:-2]+['Fact']+['NParc']      # Agrega la columna numero de parcelas por Rodal
    df['Densidad']=df['Fact']/df['NParc'] # Calcula el valor de densidad para cada arbol (se divide por el numero de parc)

    ##### t1.to_excel(path3+ 'zz-t1.xlsx' ,'Todos los Modelos', index=False, header=True)
    t1_Rod_Max = t1['NParc'].max()

    # GENERA LOS 3 MODELOS DE REGRESION Y GRAFICA LAS RELACIONES DAP-H
    coefs  = {}

    cols = ['Clave_Rodal','Modelo','a','b','n','P','R']
    df_model = pd.DataFrame(columns=cols)
    df_model1 = pd.DataFrame(columns=cols)

    df_output = pd.DataFrame(columns=list(df)+['Ht_1','Ht_2','Ht_3','Ht_est'])
    df_rodal_2 = pd.DataFrame(columns=list(df)+['Ht_1','Ht_2','Ht_3','Ht_est'])

    #=00===========================================================
    n_rodales = len(rodales)    # N° Rodales
    n_parcelas = len(parcelas)  # N° Rodales

    # n_rod : Nª Graficos totales tiene que ser > que el numero de rodales - jaime - A > t1 menos espaciam
    # A > t1 menos espaciam  - A < tt sube los graficos hacia arriba
    if n_rodales > 0  and n_rodales <= 3  : n_rod=5    ; tt=1.25 ; t1=0.040 
    elif n_rodales > 3  and n_rodales <= 6  : n_rod=6  ; tt=1.22 ; t1=0.035
    elif n_rodales > 6  and n_rodales <= 9  : n_rod=9  ; tt=1.14 ; t1=0.025
    elif n_rodales > 9  and n_rodales <= 12 : n_rod=12 ; tt=1.12 ; t1=0.020
    elif n_rodales > 12 and n_rodales <= 15 : n_rod=15 ; tt=1.09 ; t1=0.017
    elif n_rodales > 15 and n_rodales <= 18 : n_rod=18 ; tt=1.07 ; t1=0.014
    elif n_rodales > 18 and n_rodales <= 21 : n_rod=21 ; tt=1.05 ; t1=0.011 #
    elif n_rodales > 21 and n_rodales <= 24 : n_rod=24 ; tt=1.045 ; t1=0.0095
    elif n_rodales > 24 and n_rodales <= 27 : n_rod=27 ; tt=1.041 ; t1=0.0085
    elif n_rodales > 27 and n_rodales <= 30 : n_rod=30 ; tt=1.036 ; t1=0.0075
    elif n_rodales > 30 and n_rodales <= 33 : n_rod=33 ; tt=1.031 ; t1=0.0065
    elif n_rodales > 33 and n_rodales <= 36 : n_rod=36 ; tt=1.031 ; t1=0.0065
    elif n_rodales > 36 and n_rodales <= 39 : n_rod=39 ; tt=1.025 ; t1=0.0055 #
    elif n_rodales > 39 and n_rodales <= 42 : n_rod=42 ; tt=1.024 ; t1=0.0051 
    elif n_rodales > 42 and n_rodales <= 45 : n_rod=45 ; tt=1.023 ; t1=0.0047 
    elif n_rodales > 45 and n_rodales <= 48 : n_rod=48 ; tt=1.022 ; t1=0.0043 
    elif n_rodales > 48 and n_rodales <= 51 : n_rod=51 ; tt=1.022 ; t1=0.0040 #
    elif n_rodales > 51 and n_rodales <= 54 : n_rod=54 ; tt=1.021 ; t1=0.0034
    elif n_rodales > 54 and n_rodales <= 57 : n_rod=57 ; tt=1.019 ; t1=0.0032
    elif n_rodales > 57 and n_rodales <= 60 : n_rod=60 ; tt=1.019 ; t1=0.0030
    elif n_rodales > 60 and n_rodales <= 63 : n_rod=63 ; tt=1.018 ; t1=0.0028
    elif n_rodales > 63 and n_rodales <= 66 : n_rod=66 ; tt=1.018 ; t1=0.0026
    elif n_rodales > 66 and n_rodales <= 69 : n_rod=69 ; tt=1.016 ; t1=0.0026
    elif n_rodales > 69 and n_rodales <= 72 : n_rod=72 ; tt=1.014 ; t1=0.0026 # ok
    elif n_rodales > 72 and n_rodales <= 75 : n_rod=75 ; tt=1.014 ; t1=0.0026
    elif n_rodales > 75 and n_rodales <= 78 : n_rod=78 ; tt=1.014 ; t1=0.0026
    elif n_rodales > 78 and n_rodales <= 81 : n_rod=81 ; tt=1.014 ; t1=0.0026 # ok JFC
    elif n_rodales > 81 and n_rodales <= 84 : n_rod=84 ; tt=1.012 ; t1=0.0024
    elif n_rodales > 84 and n_rodales <= 87 : n_rod=87 ; tt=1.012 ; t1=0.0024 # ok JFC
    elif n_rodales > 87 and n_rodales <= 90 : n_rod=90 ; tt=1.012 ; t1=0.0024 # ok JFC
    elif n_rodales > 90 and n_rodales <= 93 : n_rod=93 ; tt=1.012 ; t1=0.0022 # ok JFC
    elif n_rodales > 93 and n_rodales <= 96 : n_rod=96 ; tt=1.010 ; t1=0.0020 # ok JFC
    elif n_rodales > 96 and n_rodales <= 99 : n_rod=99 ; tt=1.0070 ; t1=0.0015 # ok JFC
    elif n_rodales > 99 and n_rodales <= 102: n_rod=102 ; tt=1.007 ; t1=0.00015

    y_len = 3   # N° de graficos horizontales - jaime
    partes=y_len

    x_len = int(np.ceil(n_rod/y_len))
    dap_limit = int(np.ceil((max_dap+5)/5)*5)

    #fig,axs = plt.subplots(x_len,y_len,figsize=(23,30)) # jaime
    #fig,axs = plt.subplots(x_len,y_len,figsize=(23,80)) 
    #fig,axs = plt.subplots(x_len,y_len,figsize=(23,n_rod*2)) # 21 rodales

    if op_graf_1 == 'si' : fig,axs = plt.subplots(x_len,y_len,figsize=(23,n_rod*2)) 
    #============================================================

    xx = np.linspace(1,dap_limit,dap_limit)

    jj= 1 # Contador de graficos

    if op_graf_1 == 'si':
        ############################################################################################################
        fig.text(0,tt,'INVENTARIO : '+gral_name_invent,horizontalalignment='left',fontsize=25, weight='semibold')
        fig.text(0,tt*(1-t1*1),'Archivo parcelas : '+arch_parcelas0,horizontalalignment='left',fontsize=20, weight='semibold')
        fig.text(0,tt*(1-t1*2),'Fecha Proceso : '      +fecha,horizontalalignment='left',fontsize=20, weight='semibold')
        fig.text(0.3,tt*(1-t1*2),'Fecha Inventario : ' +gral_fecha,horizontalalignment='left',fontsize=20, weight='semibold')
        fig.text(0,tt*(1-t1*3),'Informacion General : '+gral_obs,horizontalalignment='left',fontsize=20, weight='semibold')

        fig.text(0,tt*(1-t1*4.1),'GRAFICOS CON LAS MUESTRAS DE ALTURAS (m) POR RODAL'\
                +' ',horizontalalignment='left',fontsize=25, weight='semibold')

        fig.text(0.81,tt         ,'Opcion Altura : '+str(modeloH1),horizontalalignment='left',fontsize=25, weight='bold')
    #zz7    fig.text(0.81,tt*(1-t1*1),'N° Rodales  : '+str(n_rodales),horizontalalignment='left',fontsize=25, weight='bold')
    #zz7    fig.text(0.81,tt*(1-t1*2),'N° Parcelas : '+str(n_parcelas),horizontalalignment='left',fontsize=25, weight='bold')
        fig.text(0.81,tt*(1-t1*1),'N° Rodales  : '+str(n_rod1),horizontalalignment='left',fontsize=25, weight='bold')
        fig.text(0.81,tt*(1-t1*2),'N° Parcelas : '+str(n_parc1),horizontalalignment='left',fontsize=25, weight='bold')
        fig.text(0.81,tt*(1-t1*3),'N° arboles   : '+str(n_df),horizontalalignment='left',fontsize=25, weight='bold')
        fig.text(0.60,tt*(1-t1*4.1),'( '+gral_spp+' )',horizontalalignment='left',fontsize=20, weight='bold')
        ############################################################################################################

        fig.tight_layout() # Ajusta permitiendo que los ticks aparezcan completos
        fig.subplots_adjust(left=None, bottom=None, right=None, top=None, wspace=None, hspace=0.32)
                                    
    for i in range(0,n_rodales):    
        
        best_R2 = 0    
        best_model = 0

    #=00=======================================================================
        x = int(np.floor(i/partes))   # 3 = N° de ploteos en una linea de graficos  # Jaime
        y = i-x*partes
        
        df_rodal = df[(df.Clave_Rodal==rodales[i])&(df.Ht>0)].copy()  # Ht > 0
        df_rodal_1 = df[(df.Clave_Rodal==rodales[i])].copy()          # Todos los datos
        
        n = len(df_rodal)
        P = round(np.corrcoef(df_rodal.DAP,df_rodal.Ht)[0,1],3)

    #==========================================================================================================
    # Esta parte del programa se modifico para aceptar rodales que no tengan ninguna altura medida en terreno
    #==========================================================================================================

    #==========================================================================================================
    #    param_1 = np.polyfit(df_rodal.DAP,df_rodal.Ht,1)               # Ajusta linea recta o polinomio
        try:
            param_1 = np.polyfit(df_rodal.DAP, df_rodal.Ht, 1)
        except Exception as e:
            param_1 = [-0.1, 0.01]  # Assign default values if there's an error 
        
        df_rodal.loc[:,'Ht_1'] = np.poly1d(param_1)(df_rodal.DAP)      # Evalua el modelo y copia a df_rodal (Ht>0)
        df_rodal_1.loc[:,'Ht_1'] = np.poly1d(param_1)(df_rodal_1.DAP)  # Evalua el modelo y copia a df (Todos los datos)
        
    #    R2_1 = round(scipy.stats.linregress(df_rodal.Ht,df_rodal.Ht_1)[2],3)
        try:
            R2_1 = round(scipy.stats.linregress(df_rodal.Ht,df_rodal.Ht_1)[2],3)
        except Exception as e:
            R2_1=0

    #==========================================================================================================
    #    param_2, pcov2 = leastsq(func=modelo_residuales_exp,x0=(0.,1.),args=(df_rodal.DAP,df_rodal.Ht))  # Ajusta a Power
        try:
            param_2, pcov2 = leastsq(func=modelo_residuales_exp,x0=(0.,1.),args=(df_rodal.DAP,df_rodal.Ht))  # Ajusta a Power
        except Exception as e:
            param_2 = [-0.1, 0.01]  # Assign default values if there's an error 
        
        df_rodal.loc[:,'Ht_2'] = modelo_exp(df_rodal.DAP,*param_2)        # Evalua el modelo y copia a df_rodal (Ht>0)
        df_rodal_1.loc[:,'Ht_2'] = modelo_exp(df_rodal_1.DAP,*param_2)    # Evalua el modelo y copia a df (Todos los datos)
        
    #    R2_2 = round(scipy.stats.linregress(df_rodal.Ht,df_rodal.Ht_2)[2],4)
        try:
            R2_2 = round(scipy.stats.linregress(df_rodal.Ht,df_rodal.Ht_2)[2],4)
        except Exception as e:
            R2_2=0

    #========================================================================================================== 
    #    param_3 = np.polyfit(np.log(df_rodal.DAP),df_rodal.Ht,1)
        try:
            param_3 = np.polyfit(np.log(df_rodal.DAP),df_rodal.Ht,1)
        except Exception as e:
            param_3 = [-0.1, 0.01]  # Assign default values if there's an error
    
        df_rodal.loc[:,'Ht_3']   = np.poly1d(param_3)(np.log(df_rodal.DAP))   # Evalua el modelo y copia a df_rodal (Ht>0)
        df_rodal_1.loc[:,'Ht_3'] = np.poly1d(param_3)(np.log(df_rodal_1.DAP)) #Evalua el modelo y copia a df (Todos los datos)
        
    #    R2_3 = round(scipy.stats.linregress(df_rodal.Ht,df_rodal.Ht_3)[2],3)
        try:
            R2_3 = round(scipy.stats.linregress(df_rodal.Ht,df_rodal.Ht_3)[2],3)
        except Exception as e:
            R2_3=0
    #==========================================================================================================    
        
        if (R2_1>R2_2)&(R2_1>R2_3): 
            best_model = 1
            best_param = param_1
            best_R2 = R2_1
            fit_model = np.poly1d(best_param)(xx)               # Evalua el modelo y grafica
            HR2_est= df_rodal_1['Ht_1']
        elif R2_2>R2_3: 
            best_model = 2      
            best_param = param_2
            best_R2 = R2_2        
            fit_model =  modelo_exp(xx,*param_2)                # Evalua el modelo y grafica   
            HR2_est= df_rodal_1['Ht_2']
        else: 
            best_model = 3        
            best_param = np.array([param_3[1],param_3[0]])
            best_R2 = R2_3
            fit_model = np.poly1d(param_3)(np.log(xx))          # Evalua el modelo y grafica
            HR2_est= df_rodal_1['Ht_3']

        df_rodal_1.loc[:,'m1-a']=param_1[0]
        df_rodal_1.loc[:,'m1-b']=param_1[1]
        df_rodal_1.loc[:,'m2-a']=param_2[0]
        df_rodal_1.loc[:,'m2-b']=param_2[1]
        df_rodal_1.loc[:,'m3-a']=param_3[0]
        df_rodal_1.loc[:,'m3-b']=param_3[1]
        df_rodal_1['Modelo']=best_model
        df_rodal_1['Opcion']=modeloH
            
    # Selecciona modelo de altura
        if modeloH == 1:
            best_model = 1
            best_param = param_1
            best_R2 = R2_1
            df_rodal_1['Ht_est'] = df_rodal_1['Ht_1']
            fit_model = np.poly1d(param_1)(xx)
        elif modeloH==2:
            best_model = 2      
            best_param = param_2
            best_R2 = R2_2        
            df_rodal_1['Ht_est'] = df_rodal_1['Ht_2']
            fit_model =  modelo_exp(xx,*param_2) 
        elif modeloH==3:
            best_model = 3        
            best_param = np.array([param_3[1],param_3[0]])
            best_R2 = R2_3
            df_rodal_1['Ht_est'] = df_rodal_1['Ht_3']
            fit_model = np.poly1d(param_3)(np.log(xx))
        elif modeloH==4:  # Mejor correlacion y altura estimada
            df_rodal_1['Ht_est'] = HR2_est
        elif modeloH==5:
            best_model = 1
            best_param = param_1
            best_R2 = R2_1
            fit_model = np.poly1d(best_param)(xx)      
        elif modeloH == 6:
            best_model = 2
            best_param = param_2
            best_R2 = R2_2  
            fit_model =  modelo_exp(xx,*param_2)                 
        elif modeloH==7:
            best_model = 3        
            best_param = np.array([param_3[1],param_3[0]])
            best_R2 = R2_3
            fit_model = np.poly1d(param_3)(np.log(xx))
        elif modeloH==8:  # Mejor correlacion y altura real
            df_rodal_1['Ht_est'] = HR2_est
        elif modeloH==9:
            df_rodal_1['Ht_est'] = df_rodal_1['Ht']
            
    #    df_rodal_2 = df_rodal_2.append(df_rodal_1)   # Va adicionando los datos de cada rodal
        df_rodal_2 = pd.concat([df_rodal_2,df_rodal_1])
        
    #    df_output = df_output.append(df_rodal)
        df_output = pd.concat([df_output,df_rodal])
        
        coefs[rodales[i]] = best_param
        a = round(best_param[0],3)
        b = round(best_param[1],3)
        
        if best_model == 1:
            df_model.loc[len(df_model)] = [rodales[i],best_model,b,a,n,P,best_R2]
        else:
            df_model.loc[len(df_model)] = [rodales[i],best_model,a,b,n,P,best_R2]
        
        df_model1.loc[len(df_model1)] = [rodales[i],1,round(param_1[1],4),round(param_1[0],4),n,P,R2_1]
        df_model1.loc[len(df_model1)] = [rodales[i],2,round(param_2[0],4),round(param_2[1],4),n,P,R2_2]
        df_model1.loc[len(df_model1)] = [rodales[i],3,round(param_3[1],4),round(param_3[0],4),n,P,R2_3]  

        if op_graf_1 == 'si':
            axs[x,y].plot(xx,fit_model, c='r',linestyle='-')    
            axs[x,y].scatter(df_rodal.DAP,df_rodal.Ht)
            zrod=str(jj)+str(rodales[i])
        #    axs[x,y].set_title(rodales[i],fontsize=15, weight='semibold')
            axs[x,y].set_title(str(jj)+"-"+str(rodales[i]),fontsize=15, weight='semibold')
            jj=jj+1

        # Genera factor para graficar la coordenada Y de los coefs a,b,r,modelo,n ()
            aux = 3.1
            if max_ht>40:
                f5=aux*5
                f4=aux*4
                f2=aux*2
                f1=aux*1
                f0=aux*0
            else:
                f5=aux*5*0.6
                f4=aux*4*0.6
                f2=aux*2*0.6
                f1=aux*1*0.6
                f0=aux*0

        # Genera factor para graficar la coordenada X de los coefs a,b,r,modelo,n ()
            hh=35
        #     if   max_dap <= 20                    : h1=hh*0.36   
        #     elif max_dap >  20  and max_dap <= 30 : h1=hh*0.58 #
        #     elif max_dap >  30  and max_dap <= 40 : h1=hh*0.82 #
        #     elif max_dap >  40  and max_dap <= 50 : h1=hh*1.05 #
        #     elif max_dap >  50  and max_dap <= 60 : h1=hh*1.27 #
        #     elif max_dap >  60  and max_dap <= 70 : h1=hh*1.45 #
        #     elif max_dap >  70  and max_dap <= 80 : h1=hh*1.65 #
        #     elif max_dap >  80  and max_dap <= 90 : h1=hh*1.90 #
        #     elif max_dap >  90  and max_dap <= 100: h1=hh*2.15 #
        #     elif max_dap > 100                    : h1=hh*2.40

            x1=(0.0222*max_dap + 0.1453)*hh # regresion con factor para graficar la coordenada X de los coefs a,b,r,modelo,n ()

            if best_model == 1:
        #       axs[x,y].text(max_dap-10, 1 + f5,'modelo = '+str(best_model),fontsize=15)
                axs[x,y].text(x1, 1 + f5,'modelo = '+str(best_model),fontsize=15)
                axs[x,y].text(x1, 1 + f4,'R = '+str(best_R2),fontsize=16)
                axs[x,y].text(x1, 1 + f2,'n = '+str(n),fontsize=15)
                axs[x,y].text(x1, 1 + f1,'a = '+str(b),fontsize=15)
                axs[x,y].text(x1, 1 + f0,'b = '+str(a),fontsize=15)

            else:
                axs[x,y].text(x1, 1 + f5,'modelo = '+str(best_model),fontsize=16)
                axs[x,y].text(x1, 1 + f4,'R = '+str(best_R2),fontsize=16)   
                axs[x,y].text(x1, 1 + f2,'n = '+str(n),fontsize=16)
                axs[x,y].text(x1, 1 + f1,'a = '+str(a),fontsize=16)
                axs[x,y].text(x1, 1 + f0,'b = '+str(b),fontsize=16)    

            axs[x,y].set_xlim([0,max_dap+5])  # jaime
            axs[x,y].set_ylim([0,max_ht+5])

        # Escribe etquetas y tamaños de letras
            plt.setp(axs[x,y].get_xticklabels(), fontsize=14, fontweight="bold",horizontalalignment="center")
            plt.setp(axs[x,y].get_yticklabels(), fontsize=12, fontweight="bold",horizontalalignment="right")    
            axs[x,y].set_xlabel('DAP (cm)'            ,fontsize=14,fontweight="bold")
            axs[x,y].set_ylabel('Alturas muestras (m)',fontsize=10,fontweight="bold",horizontalalignment="left")

    # FIN DEL LOOP--------------------------------------------------------------------------------    

    if modeloH==5:
        df_rodal_2['Ht_est'] = [ y if x==0 else x for x,y in zip(df_rodal_2['Ht'],df_rodal_2['Ht_1']) ]
    elif modeloH==6:
        df_rodal_2['Ht_est'] = [ y if x==0 else x for x,y in zip(df_rodal_2['Ht'],df_rodal_2['Ht_2']) ]
    elif modeloH==7:
        df_rodal_2['Ht_est'] = [ y if x==0 else x for x,y in zip(df_rodal_2['Ht'],df_rodal_2['Ht_3']) ]
    elif modeloH==8:
        df_rodal_2['Ht_est'] = [ y if x==0 else x for x,y in zip(df_rodal_2['Ht'],df_rodal_2['Ht_est']) ]

    num_modelos =len(df_model)
    
    # Genera Grafico de Regresiones
    if op_graf_1 == 'si':
        plt.close()
        fig.savefig(path3+'(6)-Graficos_Regresiones_______( ' + newdir + '.pdf', bbox_inches='tight')
    else: 
        # Genera grafico vacio de regresion por tener mas de 99 rodales
        fig, ax = plt.subplots()                 # Create a blank figure
        ax.axis('off')                           # Hide axes

        message = "El N° maximo a graficar de modelos de regresion DAP-Altura es 99." +\
                "\nEste inventario genero : " + str(num_modelos) + " modelos.\n"    +\
                "\n** EL GRAFICO NO FUE GENERADO **\n"  +\
                "\n( Cabe destacar que esto es solo para efectos de graficos" +\
                "\n y no hay limite en el numero de modelos de regresion a calcular )"
            
        ax.text(0.5, 0.5, message, horizontalalignment='center',verticalalignment='center',\
                fontsize=10,color='red',fontweight='bold')
        fig.savefig(path3+'(6)-Graficos_Regresiones_______( ' + newdir + '.pdf', bbox_inches='tight')
        plt.close(fig)

    df_model1 = df_model1.sort_values(['Clave_Rodal','Modelo'],ascending = [True,True])
    df_model1=df_model1.reset_index()
    df_model1.rename(columns={'index':'N°'},inplace=True)
    df_model1['N°'] = df_model1.index+1

    ### ARCHIVO EXCEL CON COEFICIENTES DE LOS MODELOS DE REGRESION
    ###df_model1.to_csv(path3+file24,index=False)                          ##---> en formato csv

    df_model1.loc[df_model1['n'] == 0, ['a', 'b']] = 0
    df_model1.to_excel(path3+ file23 ,'Todos los Modelos', index=False, header=True) ##---> en formato excel

    # CALCULA LA ALTURA DE LOS 100 ARBOLES
    ht2 = df_rodal_2[['Clave_Parcela','N-Arbol','Ht_est','Fact']]

    # Ordena por Hest de mayor a menor
    ht2 = ht2.sort_values(['Clave_Parcela','Ht_est'],ascending = [True,False])

    # Acumula la densidad por clave
    ht3 = ht2.groupby(['Clave_Parcela','Ht_est','N-Arbol'],sort=False).sum().groupby(level=0).cumsum().reset_index()

    # promedia las H_est
    ht3a = ht3.groupby(['Clave_Parcela']).agg({'Ht_est':['mean']})  
    ht3a = ht3a.droplevel(axis=1, level=1).reset_index()

    ht3.rename(columns={'Ht_est':'H_100'},inplace=True)      # Separa las alturas bajo 100 y sobre 100

    ht3['Marca'] = [ 1 if x>100 else 0 for x in ht3['Fact']]

    ht77 = ht3[ht3.Marca==0].groupby(['Clave_Parcela']).agg({'H_100':['mean']}).reset_index()
    ht77 = ht77.droplevel(axis=1, level=1).reset_index()

    ht77 = pd.merge(ht77,ht3a,on=['Clave_Parcela'],how='left') # Une H_100 con Ht_est
    #ht77.to_excel(path2 + 'zz1-ht77.xlsx'  ,'zalida', index=True, header=True)

    #('Ht_est', 'mean')
    df_rodal_2['H_100']  = ht3[['H_100']]

    # Escribe archivo "parcelas_output" para el modelo Trozador
    header1=['N-Inv','Fecha-Inv','Predio','Id-Predio','Rodal','Spp','Apla','Edad INV','Sup-Parc']
    header2=['Parcela','N-Arbol','DAP','Ht','Ht_est','H_100','Ht_1',
            'Ht_2','Ht_3','Fact','NParc','Opcion','Hpoda','Marca']
    header3=['C1','h1-C1','C2','h2-C2','C3','h3-C3','C4','h4-C4','C5','Sanidad','Team','Modelo',\
            'Clave_Rodal','Clave_Parcela']
    header4=['SLOPE','EXPO','UTM-N','UTM-E','DATA1','DATA2','DATA3','DATA4','DATA5','Densidad'] 
    header = header1+header2+header3+header4

    df_rodal_2['Opcion']=df_rodal_2['Opcion'].astype(int)
    df_rodal_2['Densidad']=df['Densidad']         # Agrega la columna densidad por Rodal

    ### ARCHIVOS DE SALIDA 
    # '(8)-Parcelas_Output.csv' (Archivo para chequeo de headers - y que lee el programa Graficos - se puede borrar)
    if fortran == 'si':
        df_rodal_2.to_csv(path3 + '(8)-Parcelas_Output.csv', index=False, header=True, columns = header)

    ## Parcelas_Output.txt'  - *** # Archivo de ingreso al trozador (obligatorio)             
    if fortran == 'si': df_rodal_2.to_csv(path3+'Parcelas_Output.txt',index=False,header=False, sep='\t',columns = header)

    # Genera el archivo de entrada al Trozador con header
    if fortran1 == 'si':df_rodal_2.to_excel(path3+ 'Parcelas_Output.xlsx' ,'Input-Trozador', index=False, header=True)

    #---------------------------------------------------------------------------------
    # ULTIMA PARTE DEL PROGRAMA PARA FORMATEAR EL ARCHIVO : '(3)-Coefs_Modelos_H.xlsx'
    #---------------------------------------------------------------------------------

    # RUTINA PARA FORMATEAR HEADER, LETRAS Y FORMATOS 
    def format10(ws):  # Formatea con fondo amarillo
        formato1 = Font(bold=True, italic=False, color='000000')  
        formato2 = PatternFill(start_color='FFFF66', fill_type = 'solid')
        
        for fila1 in ws["1:1"]:
            fila1.font = formato1
            fila1.fill = formato2
                    
    def format30(ws):    # Formatea con fondo Naranjo - Modelos seleccionados
        formato1 = Font(bold=True, italic=False, color='000000')
        formato2 = PatternFill(start_color='FF8000', fill_type = 'solid')
        
        for fila1 in ws["1:1"]:
            fila1.font = formato1
            fila1.fill = formato2
            
    # PONE CUADRICULADO FINO PARA LOS MODELOS
    def set_border(ws1, cell_range):
        thin = Side(border_style="thin", color="000000")
        for row in ws1[cell_range]:
            for cell in row:
                cell.border = Border(top=thin, left=thin, right=thin, bottom=thin)
                
    # RUTINA PARA PONER COLOR SOLO A ALGUNAS COLUMNAS 
    def format30(cols,ws):
        color1 = PatternFill(start_color="00FFCC00",end_color="00FFCC00",fill_type="solid") # Color Naranjo
    #    color1 = PatternFill(start_color="00FFFFFF",fill_type="solid") # Color blanco o transparente
        
        for col in cols:
            ws[col+'1'].fill = color1
        
    ######################################################################################
    # RUTINA PARA FORMATEAR HEADER, LETRAS Y FORMATOS - FORMAT1
    def format1(wws):
        # Formatea con fondo CELESTE CLARO
        formato1 = Font(bold=True, italic=False, color='000000')    # rojo: '000000'
        formato2 = PatternFill(start_color='DAEEF3', fill_type = 'solid')
        
        for fila1 in wws["1:1"]:
            fila1.font = formato1
            fila1.fill = formato2
            
        # Centra todas las columnas
        for col in wws.columns:
                for cell in col:
                    cell.alignment = Alignment(horizontal='center')

    ######################################################################################
    # RUTINA PARA PONER COLOR A LAS COLUMNAS DE LA CLAVE DE RODAL' - FORMAT3
    def format3(cols,ws1):
        color1 = PatternFill(start_color="16365C",end_color="16365C",fill_type="solid") # Celeste Oscuro
        
        for col in cols:
            ws1[col+'1'].fill = color1

    ######################################################################################
    def format4(cols,ws1):
        color_celes_claro = PatternFill(start_color="8DB4E2",end_color="8DB4E2",fill_type="solid") # Color Celeste Claro

        for col in cols:
            ws1[col+'1'].fill = color_celes_claro                    

    #======================================================================================
    # TODOS LOS MODELOS
    #======================================================================================
    name_archivo = path3+file23   # '(3)-Coefs_Modelos_H.xlsx
    wb = openpyxl.load_workbook(name_archivo)
    ws = wb['Todos los Modelos']

    ws['F1']= "N° arb DAP-H"
    ws.freeze_panes = ws['A2']
    ws.column_dimensions['A'].width = 8
    ws.column_dimensions['B'].width = 40
    ws.column_dimensions['F'].width = 14

    format10(ws) # Formatea con fondo amarillo todos los modelos

    # Formatea ws la columna con '#,##0'
    cols = ['A','F']
    format2(cols,ws,2) 

    #color1c = PatternFill(start_color="00FFCC99", end_color="00FFCC99",fill_type="solid") # Naranjo palido
    color1c = PatternFill(start_color='FFA500', end_color='FFA500', fill_type='solid')

    # TODOS LOS MODELOS DE REGRESION h=f(DAP)
    ws['J3']= "MODELOS" ; ws['J3'].font = Font(bold=True) ; ws['J3'].fill  = color1c
    ws['J4']= "(1)"
    ws['J5']= "(2)"
    ws['J6']= "(3)"

    col=['A']
    for col in ws.columns:
        for cell in col:
            cell.alignment = Alignment(horizontal='center')
            
    #danita
    for cell in ws['B']: # Clave_Rodal
        cell.alignment = Alignment(horizontal='left')

    # Formatea ws - las columnas con '#,##0.0
    # cols = ['H']
    # format2(cols,ws,1)

    # Formatea ws la columna con '#,##0'
    cols = ['A','F']
    format2(cols,ws,2) 

    set_border(ws, 'J3:K6') # PONE UN BORDE FINO

    ws['k3']= "Modelo de Regresion Altura = f(DAP)" ; ws['K3'].font = Font(bold=True) ; ws['K3'].fill  = color1c

    ws['K4']= "H = a + b*DAP"             ; ws['K4'].font = Font(bold=True)
    ws['K5']= "H = a + b*EXP(-0.05*DAP)"  ; ws['K5'].font = Font(bold=True)
    ws['K6']= "H = a + b*ln(DAP)"         ; ws['K6'].font = Font(bold=True)

    # Formatea ws con 4 decimales y rojos los negativos'
    cols = ['D','E','G']
    format2(cols,ws,3)

    ws.column_dimensions['I'].width = 12
    ws.column_dimensions['J'].width = 35

    ws.delete_cols(7, 1) # Borra el estadigrafo P
    # Zoom de la planilla
    ws.sheet_view.zoomScale = 80

    wb.save(name_archivo)
    wb.close()

    #--------------------------------------------------------------------------------------
    # Agrega la hoja con los mejores modelos a la planilla que tiene todos los modelos
    #--------------------------------------------------------------------------------------
    # Graba los mejores modelos H
    np_spp=len(df_model)   # Numero de modelos DAP-H (Rodales spp/rodal)
    df_model.loc[df_model['n'] == 0, ['a', 'b']] = 0
    df_model.to_excel(path3+ 'zz-paso3.xlsx','Modelos Seleccionados', index=False, header=True)                  

    df_model=df_model.reset_index()
    df_model.rename(columns={'index':'Id_Rod'},inplace=True)
    df_model['Id_Rod'] = df_model.index+1

    with pd.ExcelWriter(name_archivo, engine='openpyxl', mode='a') as writer:
        df_model.to_excel(writer,sheet_name='Modelos Seleccionados',index=False)
    #     existing_writer._save()
    #     writer.close()
    #     writer.save()    # No es ncesario grabar la planilla escrita

    #df_model.to_excel(path3+'check2.xlsx','Modelos Seleccionados', index=False, header=True)

    #--------------------------------------------------------------------------------------------------

    os.remove(path3+'zz-paso3.xlsx')

    #======================================================================================
    # Formatea df_model1 (hoja con los coefs de los mejores modelos de H) : '(3)-Coefs_Modelos_Altura.xlsx'
    # name_archivo = path3+'(3)-Coefs_Modelos_Altura.xlsx'
    # name_archivo = path3+'(3)-Coefs_Modelos_Altura_' + newdir + '.xlsx'
    wb = openpyxl.load_workbook(name_archivo)

    #======================================================================================
    # MODELOS SELECCIONADOS
    #======================================================================================
    ws = wb['Modelos Seleccionados']
    ws['J3']= "MODELOS" ; ws['J3'].font = Font(bold=True) ; ws['J3'].fill  = color1c
    ws['J4']= "  (1)"
    ws['J5']= "  (2)"
    ws['J6']= "  (3)"

    col=['A']
    for col in ws.columns:
        for cell in col:
            cell.alignment = Alignment(horizontal='center')
            
    #danita
    for cell in ws['B']: # Clave_Rodal
        cell.alignment = Alignment(horizontal='left')

    set_border(ws, 'J3:K6') # PONE UN BORDE FINO

    ws['k3']= "Modelo de Regresion Altura = f(DAP)" ; ws['K3'].font = Font(bold=True) ; ws['K3'].fill  = color1c

    ws['K4']= "H = a + b*DAP"             ; ws['K4'].font = Font(bold=True)
    ws['K5']= "H = a + b*EXP(-0.05*DAP)"  ; ws['K5'].font = Font(bold=True)
    ws['K6']= "H = a + b*ln(DAP)"         ; ws['K6'].font = Font(bold=True)

    # Formatea ws con #.###  DANI
    cols = ['A','F']
    format2(cols,ws,2)

    # # Formatea ws con ENTERO
    # cols = ['A']
    # format2(cols,ws,2)  # dani

    # Formatea ws con 4 decimales y rojos los negativos'
    cols = ['D','E','H']
    format2(cols,ws,3)

    ws['F1']= "N° arb DAP-H"

    comment = Comment('Numeracion de Rodales: A esta columna se le asigno una numeracion secuencial unica \
    de 1 a n para facilitar la identificacion de cada valor en los graficos.','')
    ws["A1"]='Id_Rod_Spp'
    ws["A1"].comment = comment
    comment.width = 300
    comment.height = 120    

    ws.freeze_panes = ws['A2']
    ws.column_dimensions['A'].width = 12
    ws.column_dimensions['B'].width = 40
    ws.column_dimensions['F'].width = 15
    ws.column_dimensions['J'].width = 35
    ws.column_dimensions['I'].width = 12

    # Formatea con fondo amarillo todos los modelos linea 1 completa
    # format30(ws)

    # Colorea con naranjo solo las columnas de la clave de rodal      
    cols = ['A','B','C','D','E','F','G','H']     
    format30(cols,ws)

    # Formatea ws - las columnas con '#,##0.0
    cols = ['F','G']  
    format2(cols,ws,1)     

    # Formatea ws la columna con '#,##0' 
    cols = ['F']
    format2(cols,ws,2) # jaime

    ws.delete_cols(7, 1) # Borra el estadigrafo P
    # Zoom de la planilla
    ws.sheet_view.zoomScale = 80

    wb.save(name_archivo)
    wb.close()

    #file = open(path3+'zz-paso1.xlsx')
    #file.close()

    ahora = datetime.now()
    t_proc4 = ahora.strftime("%d-%m-%y %H:%M:%S")
    t_proc4= '3/5 Calyper_Regresion      : ' + t_proc4


    # In[ ]:


    # LEE TABLA DE VOLUMEN - CONAF-dani
    tabla_vol = path4+'Modelos-Volumen.xlsx'
    if nombreArchivo is not None:
        tabla_vol = path4 + nombreArchivo
    print(f"tabla_vol: {tabla_vol}")  
    df_vol = pd.read_excel(tabla_vol,'m3arbol')
    os.remove(tabla_vol)
    print(f"Archivo {tabla_vol} eliminado correctamente.")

    df_vol['VOLUMEN'] = df_vol['VOLUMEN'].str.replace(' ', '', regex=False)

    # VALIDA EL INGRESO DE LAS FORMULAS DE VOLUMEN
    # Function to check if a string contains at least one number
    def contains_number(value):
        if isinstance(value, str):
            return any(char.isdigit() for char in value)
        return False

    # Evalua que que exista al menos un numero y que se parta con V=0
    # df_vol['VOLUMEN'] = df_vol['VOLUMEN'].apply(lambda x: x if contains_number(x) else 'V=-77')
    # df_vol['VOLUMEN'] = df_vol['VOLUMEN'].apply(lambda x: 'V=-77' if not (x.startswith('V') and x[1] == '=') else x)
    df_vol['VOLUMEN'] = df_vol['VOLUMEN'].apply(lambda x: x if str(x).startswith('V=') else '-77')

    # REEMPLAZA LAS FUNCIONES MATEMATICAS POR LA SINTAXIS EXCEL
    df_vol['VOLUMEN'] = df_vol['VOLUMEN'].str.replace(r'\bln\b', 'math.log', regex=True)
    df_vol['VOLUMEN'] = df_vol['VOLUMEN'].str.replace(r'(?<!math\.)log\b', 'math.log10', regex=True)
    #df_vol['VOLUMEN'] = df_vol['VOLUMEN'].str.replace('ln'  , 'math.log')
    #df_vol['VOLUMEN'] = df_vol['VOLUMEN'].str.replace('log', 'math.log10')

    df_vol['VOLUMEN'] = df_vol['VOLUMEN'].str.replace('exp' , 'math.exp')
    df_vol['VOLUMEN'] = df_vol['VOLUMEN'].str.replace('sqrt', 'math.sqrt')
    df_vol['VOLUMEN'] = df_vol['VOLUMEN'].str.replace('^'  , '**')

    # Hace un split de las formulas y crea las columna 'form1' y form2'
    df_vol['form1'] =  df_vol['VOLUMEN'].str.split('=').str[0] # A la derecha del signo igual
    df_vol['form2'] =  df_vol['VOLUMEN'].str.split('=').str[1] # A la derecha del signo igual

    # REEMPLAZA LAS VARIABLES D Y H POR x e y PARA PODER EVALUAR LAS FORMULAS
    df_vol['form2'] = df_vol['form2'].str.replace('D'  , 'x')
    df_vol['form2'] = df_vol['form2'].str.replace('H'  , 'y')

    # elimina los blancos de 'V'
    df_vol['form1'] = df_vol['form1'].str.replace(' ', '')

    # JOIN DE LA PLANILLA EXCEL DE PARCELAS Y LA TABLA EXCEL CON LOS MODELOS DE VOLUMEN
    #df111['original_index'] = df111.index # Crea un indice para mantener el orden original de la tabla

    df_merged = pd.merge(df_rodal_2,df_vol[['Id_Volumen','form1','form2','ESPECIE']],
                        left_on='DATA5',right_on='Id_Volumen',how='left')
    df_merged = df_merged.sort_values(['Predio','Rodal','Apla','Edad INV','Parcela','N-Arbol','Spp'])

    #df_merged.to_excel(path2 + 'zz-df-merged-0.xlsx' ,'Inventario', index=False, header=True)


    # In[ ]:


    #---------------------------------------------------------------------------------------------
    # Evaluate forms using variables from columns 'DAP' and 'Ht' (x,y) - VOLUMEN
    #---------------------------------------------------------------------------------------------
    def apply_formula(row):
        try:      
            if row['Ht_est'] <= 0:  # Check if 'Ht_est' is 0
                return 0
            # Evaluate the formula using numpy functions
            return eval(row['form2'], {'math': math, 'x': row['DAP'], 'y': row['Ht_est']})
        except Exception as e:
            return -88
        
    # Apply the formula to compute column1
    df_merged['Vol_est'] = df_merged.apply(apply_formula, axis=1)
    df_merged.loc[df_merged['Ht_est'] <= 0, ['Ht_est','H_100','Ht_1','Ht_2','Ht_3']] = 0

    df_rodal_2=df_merged


    # In[ ]:


    #---------------------------------------------------------------------------------------------
    #CONAF
    ht2['Clave_Parcela1'] = ht2['Clave_Parcela'].astype(str) + ht2['N-Arbol'].astype(str)
    ht2 = pd.merge(ht2,df_rodal_2[['Clave_Parcela1','Vol_est']],left_on='Clave_Parcela1',right_on='Clave_Parcela1',how='inner')

    selected_columns = df_rodal_2[['N-Inv','Fecha-Inv','Predio','Id-Predio','Rodal','Spp','Apla','Edad INV',
                                'Parcela','N-Arbol','DAP','Ht','Ht_est','DATA5','ESPECIE','Vol_est','Ht_1','Ht_2','Ht_3',
                                'm1-a','m1-b','m2-a','m2-b','m3-a','m3-b','Modelo','Opcion']]

    selected_columns = selected_columns.rename(columns={'DATA5': 'Id-Vol'})
    selected_columns = selected_columns.rename(columns={'Ht': 'Ht-real'})

    #file_vol='(9)-Volumenes-Check.xlsx'+ newdir + '.xlsx' 
    file_vol='(9)-Volumenes-Check----------(' + newdir + '.xlsx'  
    selected_columns.to_excel( path3 + file_vol ,'Chequeo Volumenes', index=False, header=True)

    # Load the Excel file
    wb = load_workbook(path3 + file_vol )
    ws = wb.active

    #------------------------------------------------------------------------
    # Marca con azul todos los arboles con mas de 2 m3/arbol        
    # Define the font color (blue) for text
    blue_font = Font(color="0000FF")

    # Assuming 'vol' is in column 'P'
    vol_column = 'P'

    # Iterate through the 'vol' column and apply blue font if the value > 10
    for cell in ws[vol_column][1:]:  # Skipping the header
        if isinstance(cell.value, (int, float)) and cell.value > 2:
            cell.font = blue_font
    #------------------------------------------------------------------------

    ws['L1']= "Ht>0"

    cols = ['K','L','M','Q','R','S']
    format2(cols,ws,1)

    cols = ['N']
    format2(cols,ws,2) 

    cols = ['P','T','U','V','W','X','Y']   #   0.0000 en rojo
    format2(cols,ws,3)

    ws.column_dimensions['B'].width = 12
    ws.column_dimensions['C'].width = 20
    ws.column_dimensions['F'].width = 16

    ws.column_dimensions['K'].width = 8
    ws.column_dimensions['L'].width = 8
    ws.column_dimensions['M'].width = 8

    ws.column_dimensions['N'].width = 8

    ws.column_dimensions['O'].width = 15
    ws.column_dimensions['P'].width = 10
    ws.column_dimensions['Q'].width = 7
    ws.column_dimensions['R'].width = 7
    ws.column_dimensions['S'].width = 7

    ws.column_dimensions['T'].width = 11
    ws.column_dimensions['U'].width = 11
    ws.column_dimensions['V'].width = 11
    ws.column_dimensions['W'].width = 11
    ws.column_dimensions['X'].width = 11
    ws.column_dimensions['Y'].width = 11
    
    # Colorea con celeste las columnas
    format1(ws)
    # Colorea con Azul oscuro la clave de rodal de Rodales
    cols = ['C','D','E','F','G','H']      # Rodales
    format3(cols,ws)

    # PINTA DE AMARILLO LAS LETRAS
    ws['C1'].font = Font(color = "FFFF00",bold=True) # underline='double'
    ws['D1'].font = Font(color = "FFFF00",bold=True)
    ws['E1'].font = Font(color = "FFFF00",bold=True)
    ws['F1'].font = Font(color = "FFFF00",bold=True)
    ws['G1'].font = Font(color = "FFFF00",bold=True)
    ws['H1'].font = Font(color = "FFFF00",bold=True)

    # Define the fill with the color #92D050 (light green)
    light_green_fill = PatternFill(start_color="92D050", end_color="92D050", fill_type="solid")
    # Apply the light green fill to cells K1, L1, and M1
    for cell in ['K1','L1','M1','N1','O1','P1']:
        ws[cell].fill = light_green_fill

    for cell in ws['C']:
        cell.alignment = Alignment(horizontal='left')
    for cell in ws['F']:
        cell.alignment = Alignment(horizontal='left')
    for cell in ws['O']:
        cell.alignment = Alignment(horizontal='left')
            
    ws.sheet_view.zoomScale = 80 # Setea zoom
    ws.freeze_panes = ws['A2'] # Parcelas

    # Save the modified Excel file
    wb.save( path3 + file_vol)

    df =pd.merge (df,ht2[['Clave_Parcela1','Ht_est','Vol_est']],left_on='Clave_Parcela1',right_on='Clave_Parcela1',how='inner')


    # In[ ]:


    #---------------------------------------------------------------------------------------------------------------
    # CALIPER_Estadif_V01 - CALCULA ESTADIGRAFOS PROG3 - PP3
    # Genera Planilla: 
    #                 (5)-Parcelas_Estadigrafos-------( Plot_La Arena-Nitens-1787-Original ).xlsx
    #---------------------------------------------------------------------------------------------------------------  
    ahora = datetime.now()
    tt = ahora.strftime("%d-%m-%y %H:%M:%S")  
    print(' (4/6) Calculo de Estadigrafos                ' + str(tt) )
    #---------------------------------------------------------------------------------------------------------------

    ## ARCHIVO DE ENTRADA - parcelas de inventario copiadas a formato CSV y ya validadas por el PROG: Caliper1
    # file1 ='Parcelas_Output.csv' -----> idem -----> 'Parcelas_Output.csv' (viene de Caliper4_Regres_vxx).
    # file1 = ( El archivo "file 21" es asignado en este programa al archivo file1 ).

    ### ARCHIVOS DE SALIDA  - estadigrafos en formato csv y xlsx
    # file2='Parcelas_Estadigrafos.csv'   # este archivo se ocupa para graficar y despues se puede borrar
    # file3='Parcelas_Estadigrafos.xlsx'  # ******** ARCHIVO USUARIO con parametros medios ********

    ######################################################################################
    # RUTINA PARA AGREGAR NUMERO DE REGISTROS A DISTINTAS HOJAS
    #ws.insert_cols(1)
    #ws.cell(row =1, column = 1).value = "N°Parc"
    def indice(wws):
        n = 1
        rf = wws.max_row
        for i in range(2,rf+1):
            wws.cell(row = i, column = 1).value = n
            n +=1
    ######################################################################################

    #### ARCHIVO DE ENTRADA 
    ##dd10 # (8) Parcelas_Output.csv
        
    #### ARCHIVOS DE SALIDA  - estadigrafos en formato csv y xlsx
    file2='(5)-Parcelas_Estadigrafos.csv'   # este archivo no es necesario generarlo
    file3='(5)-Parcelas_Estadigrafos-------( ' + newdir + '.xlsx'  # *** ARCHIVO USUARIO con parametros medios ***

    # GENERA LA INFORMACION PROMEDIO : CLAVE POR PARCELA
    t0  = df[['Clave_Rodal','Clave_Parcela']].drop_duplicates()
    t10 = df[['Clave_Rodal','Clave_Parcela','Predio','Id-Predio','N-Inv','Rodal','Spp',
            'Apla','Edad INV','Parcela','Fecha-Inv']].drop_duplicates()

    t1= df.groupby('Clave_Parcela').agg({'Fact1':['sum'],'DAP':['count','mean','std'],'ABA':['sum'],\
                                        'UTM-N':['mean'],'UTM-E':['mean']}).reset_index()

    df['Cesb'] = df['Ht']/df['DAP']
    #t2  = df[ (df['Ht']>0) ].groupby('Clave_Parcela').agg({'Ht':['mean','count','min','max','std']}).reset_index() 
    t2=df[(df['Ht']>0)].groupby('Clave_Parcela').agg({'Ht':['mean','count','min','max'],'Cesb':['mean','std']}).reset_index()

    t3  = df[  df.Hpoda>=0].groupby('Clave_Parcela').agg({'Hpoda':['mean','min','max']}).reset_index()
    t3a = df[   df.Hpoda>0].groupby('Clave_Parcela').agg({'Hpoda':['count']}).reset_index() 

    warnings.simplefilter(action='ignore', category=pd.errors.PerformanceWarning) # Ignora el warning siguiente
    t3  = pd.merge(t3,t3a,on=['Clave_Parcela'],how='left') # Arregla el problema de la altura de poda media
    t3  = t3.fillna(0)

    t4= df.groupby('Clave_Parcela').agg({'Sup-Parc':['min','max'],'Marca':['min','max',]}).reset_index()

    t1.columns  = ['Clave_Parcela','Dens','Narb_parc','DAP','CV1','ABA','UTM-N','UTM-E']

    #Conaf
    t1 = pd.merge(t1,mt2,on=['Clave_Parcela'],how='left') # join de t1 con la informacion de monte bajo (mt2)

    t2.columns  = ['Clave_Parcela','Ht','n_Ht','Ht_min','Ht_max','CV2_mean','CV2_std']          # Ht
    t3.columns  = ['Clave_Parcela','HPoda','HPoda_min','HPoda_max','n_HPoda']    # HPoda
    t3          = t3[['Clave_Parcela','HPoda','n_HPoda','HPoda_min','HPoda_max',]]  # Se cambio el orden

    t4.columns  = ['Clave_Parcela','Sup_Parc_m2_min','Sup_Parc_m2_max','Marca_min','Marca_max']    # Super-Parc - Marca

    x1= pd.merge(t1,t3,on=['Clave_Parcela'],how='left')

    x2= pd.merge(x1,t2,on=['Clave_Parcela'],how='left')     # x3 = t1  + t2 + t3 + t4 
    x2['CV1']=x2['CV1']/x2['DAP']*100
    x2['CV2']=x2['CV2_std']/x2['CV2_mean']*100

    x3= pd.merge(x2,t4,on=['Clave_Parcela'],how='left')     # x3 = t1  + t2 + t3 + t4 
    x4= pd.merge(t0,x3,on=['Clave_Parcela'],how='left')     # x4 = t0  + t1 + t2 + t3 + t4  
    x5= pd.merge(x4,t10,on=['Clave_Parcela'],how='left')    # x5 = t10 + t0 + t1 + t2 + t3 + t4  

    x5 = pd.merge(x5,ht77,on=['Clave_Parcela'],how='left')

    # Cambia nombre a columna
    x5.rename(columns={'Clave_Rodal_x':'Clave_Rodal'},inplace=True)

    #*********************************************************************
    x10 = pd.DataFrame(df.Clave_Rodal.unique(),columns=['Clave_Rodal'])

    x10 = x10.sort_values(['Clave_Rodal'],ascending = [True])
    x10 = x10.reset_index()        # Resetea el indice
    x10['index'] = x10.index + 1   # Indice a partir de 1

    # X5, X6 PARCELA
    x5 = pd.merge(x5,x10,on=['Clave_Rodal'],how='left')

    x5.rename(columns={'index':'Id_Rod'},inplace=True)
    x5 = x5.sort_values(['Clave_Rodal','Parcela'],ascending = [True,True])
    #x5 = x5.sort_values(['Predio','Spp','Apla','Edad INV','Rodal','Parcela'])
    #x5 = x5.sort_values(['Predio','Apla','Edad INV','Rodal','Parcela','Spp'])

    try:
        sitio1 =  sitio.replace("exp" ,"np.exp"       )
        sitio2 = sitio1.replace("H"   ,"x5['H_100']"      )
        sitio3 = sitio2.replace("Edad","x5['Edad INV']")
        x5['ISitio'] = eval(sitio3)
    except:
        x5['ISitio']=0 

    x5['DMC'] =  ( ( x5['ABA']*4 ) / ( math.pi*x5['Fact'] ) )**(0.5) * 100 # DMC de las parcelas

    # CAMPOS DE SALIDA DE LA PLANILLA ESTADIGRAFOS - 'Desv-St','CEsbelt'
    # X5, X6 PARCELAS
    header1= ['Id_Rod','N-Inv','Fecha-Inv','Id-Predio','Predio','Spp','Apla','Edad INV','Rodal','Parcela']
    header2= ['Narb_parc','n_Ht','n_HPoda','Fact1','Dens','Varas','DAP','CV1','CV2','H_100','ISitio']
    header3= ['Ht_est','Ht','Ht_min','Ht_max','HPoda','HPoda_min','HPoda_max','Sup_Parc_m2_min','Marca_min','Marca_max']
    header4= ['UTM-N','UTM-E','Clave_Rodal','Clave_Parcela','ABA','DMC']

    x6 = x5[header1+header2+header3+header4]

    # Resetea el indice
    x6 = x6.sort_values(['Predio','Apla','Edad INV','Rodal','Parcela','Spp'],ascending = [True,True,True,True,True,True])
    x6=x6.reset_index()
    x6['Id_Parc'] = x6.index+1
    x6['index']=x6['Id_Parc']

    # Cambia nombre a columna
    x6.rename(columns={'index':'Id_Parc'},inplace=True)
    x6.rename(columns={'Clave_Rodal_y':'Clave_Rodal'},inplace=True)

    # Genera el archivo EXCEL
    x6.loc[x6['Ht_est'] <= 0, ['Ht_est','H_100','Ht','n_Ht']] = 0 # Pone 0 para rodales sin altura
    #x6.to_excel(path3+ 'zz-x6.xlsx' ,'PARCELAS', index=False, header=True) # No Borrar

    x6.to_excel(path3+ file3 ,'PARCELAS', index=False, header=True) # No Borrar


    # In[ ]:





    # In[ ]:


    # CONAF============================================================================================
    # Perform groupby and aggregation - NIVEL PARCELAS
    df['V_ha']=df['Vol_est']*df['Fact1']
    df_parc = df.groupby(['Clave_Parcela']).agg({'V_ha': 'sum'}).reset_index()
    # Flatten column index while preserving space characters
    df_parc.columns = [''.join(col).strip().replace(' ', '_') for col in df_parc.columns.values]

    x6 = pd.merge(x6,df_parc,on=['Clave_Parcela'],how='left')

    # ESCRIBE LA HOJA DE PARCELAS
    x6.to_excel(path3+ file3 ,'PARCELAS', index=False, header=True)
    # CONAF============================================================================================


    # In[ ]:


    # Ademas genera el archivo CSV 'Parcelas-estadigrafos.csv'con el cual despues se graficara.
    x6.to_csv(path3+ file2 , index=False, header=True)

    # HOJA DE RODALES
    # t21 RODALES

    t21= x6.groupby(['Clave_Rodal','Id-Predio','Predio','Spp', 'Apla', 'Edad INV', 'Rodal']).\
    agg({'Fact1':['mean'],'Dens':['mean'],'Varas':['mean'],
        'DAP':['mean'],'DMC':['mean'],'ABA':['mean'],'H_100':['mean'],'ISitio':['mean'],
        'Ht_est':['mean'],'Ht':['mean'],'HPoda':['mean'],
        'n_Ht':['mean'],'Narb_parc':['mean','sum'],'Clave_Rodal':['count']}).reset_index()

    t21.columns  = ['Clave_Rodal','Id-Predio','Predio','Spp', 'Apla', 'Edad INV', 'Rodal',
                    'N°arb/ha','N°Varas/ha','Varas/arb',
                    'DAP','DMC','ABA','H_100','ISitio','Ht_est','Ht>0','HPoda',
                    'N°Ht>0/Parc/Rodal','N°arb/Parc/Rodal','N°arb/Rodal','N°Parc/Rodal']


    # In[ ]:


    ## CONAF22-------------------------------------------------------------------------------------


    # In[ ]:


    df1 = df.groupby('Clave_Rodal')['Parcela'].nunique().reset_index(name='frec')
    df1a= df.groupby('Clave_Rodal1')['Parcela'].nunique().reset_index(name='frec1')# N°parc sin spp

    df = pd.merge(df, df1 , on=['Clave_Rodal'] , how='inner')
    df = pd.merge(df, df1a, on=['Clave_Rodal1'], how='inner')

    df['V_ha']=df['V_ha'] /df['frec1']


    # In[ ]:


    #-------------------------------------------------------------------------------------


    # In[ ]:


    # CONAF22===========================================================================================
    df_parc = df.groupby(['Clave_Rodal', 'Spp']).agg({'V_ha': 'sum','NParc': 'mean','frec1': 'mean'}).reset_index()

    # Flatten column index while preserving space characters
    df_parc.columns = [''.join(col).strip().replace(' ', '_') for col in df_parc.columns.values]

    t21 = pd.merge(t21, df_parc, on=['Clave_Rodal', 'Spp'], how='inner')

    t21['N°Parc/Rodal-Spp']=t21['NParc']
    t21.drop('NParc', axis=1, inplace=True)

    # Hoja de Rodales---------------------------------------------
    #t21  = pd.merge(t21,df_parc,left_on=['Clave_Rodal','Spp'],right_on=['Clave_Rodal','Spp'],how='inner')

    t21['Clave']=t21['Predio'].astype(str)+'-'+t21['Id-Predio'].astype(str)+'-'+t21['Rodal'].astype(str)\
                +'-'+t21['Apla'].astype(str)+'-'+t21['Edad INV'].astype(str)


    # In[ ]:


    #-------------------------------------------------------------------------------------------------------------------------
    # Genera el n° de spp por Rodal (Count of unique 'Spp'
    grouped_df1 = t21.groupby('Clave').agg(Spp_count=('Spp','nunique')).reset_index()

    # Genera el n° de spp por parcela (Sum of unique 'N°Parc/Rodal)
    grouped_df2 = t21.groupby(['Clave','Spp']).agg(NParc_sum=('N°Parc/Rodal','mean')).reset_index()   

    # Sum 'N°Parc/Rodal
    grouped_df3 = grouped_df2.groupby(['Clave']).agg(NParc_sum=('NParc_sum','sum')).reset_index()

    # First, merge grouped_df1 with grouped_df2 on 'Clave_Rodal1'
    merged_df = grouped_df1.merge(grouped_df3, on='Clave', how='left')

    # Then, merge the result with the original df
    t21 = t21.merge(merged_df, on='Clave', how='left')
    # #-------------------------------------------------------------------------------------------------------------------------


    # In[ ]:


    # CONAF============================================================================================


    # In[ ]:


    # jaime Nmax_Parc = t21['Clave_Rodal','count'].max() # Calcula el numero max de parcelas por Rodal
    Nmax_Parc= 6

    # Hoja RESUMENs---------------------------------------------
    #t21.columns  = ['Id','Predio','Id-Predio','Rodal','Apla','N-Parc/Rodal','Spp_count','Spp_count']

    # Hoja de predios---------------------------------------------
    t22= x6.groupby(['Predio','Id-Predio','Spp']).agg({'Dens':['count'],'Narb_parc':['sum']}).reset_index()
    t22.columns  = ['Predio','Id-Predio','Spp','N° Parcelas/PREDIO-Spp','N°Arboles']

    # Hoja de N° de inventarios-----------------------------------
    t23= x6.groupby(['N-Inv','Predio','Id-Predio','Spp', 'Apla', 'Edad INV'])\
                    .agg({'Dens':['count'],'Narb_parc':['sum']}).reset_index()
    t23.columns  = ['N-Inv','Predio','Id-Predio','Spp', 'Apla','Edad INV','N°Parc/N°-INV-Spp','N°Arboles']

    # Hoja por APLA------------------------------------------------
    t24= x6.groupby(['Apla','Predio','Id-Predio','Spp', 'Edad INV'])\
                    .agg({'Dens':['count'],'Narb_parc':['sum']}).reset_index()
    t24.columns  = ['Apla','Predio','Id-Predio','Spp','Edad INV','N°Parc/APLA-Spp','N°Arboles']

    # Hoja por EDAD------------------------------------------------
    t25= x6.groupby(['Edad INV','Predio','Id-Predio','Spp', 'Apla'])\
                    .agg({'Dens':['count'],'Narb_parc':['sum']}).reset_index()
    t25.columns  = ['Edad INV','Predio','Id-Predio','Spp','Apla','N°Parc/EDAD-INV-Spp','N°Arboles']

    # Hoja por ESPECIE------------------------------------------------
    t26= x6.pivot(index=['Predio','Id-Predio','Rodal','Apla','Edad INV','Parcela'], columns='Spp', values='Dens').fillna('-')
    t26= t26.reset_index()

    # DF para grafico de VOLUMEN Stacked Bar------------------------------------------------
    t210=t21
    t210['Clave'] = t210['Predio'].astype(str) +'-'+ t210['Id-Predio'].astype(str) +'-'+ t210['Rodal'].astype(str) +'-'+\
                    t210['Apla'].astype(str)   +'-'+ t210['Edad INV'].astype(str)
    t210['V_ha'] = pd.to_numeric(t210['V_ha'], errors='coerce')

    t210 = t210.pivot(index=['Clave'], columns='Spp', values='V_ha')
    t210 = t210.reset_index()

    # Hoja Numero de parcelas por Rodal-----------------------------------------------------------
    t27 = t21.groupby(['Predio', 'Id-Predio', 'Rodal', 'Apla', 'Edad INV']).agg({
        'frec1': 'mean','Spp_count': 'mean','NParc_sum': 'mean'}).reset_index()

    #====================================================================
    # ESCRIBE PLANILLA EXCEL : (4)-Parcelas_Estadigrafos.xlsx
    #====================================================================

    with pd.ExcelWriter(path3+file3, engine='openpyxl', mode='a') as writer: # Hoja de Rodales    
        del t21['Clave']
        t21.to_excel(writer,sheet_name='Rodales-Spp',index=True) 
        
    with pd.ExcelWriter(path3+file3, engine='openpyxl', mode='a') as writer: # Hoja de predios
        t22.to_excel(writer,sheet_name='Predios',index=True)
        
    with pd.ExcelWriter(path3+file3, engine='openpyxl', mode='a') as writer: # Hoja de N° de inventarios
        t23.to_excel(writer,sheet_name='N-Invent',index=True)
        
    with pd.ExcelWriter(path3+file3, engine='openpyxl', mode='a') as writer: # Hoja por APLA
        t24.to_excel(writer,sheet_name='Apla',index=True)
        
    with pd.ExcelWriter(path3+file3, engine='openpyxl', mode='a') as writer: # Hoja por EDAD
        t25.to_excel(writer,sheet_name='Edad Invent',index=True)
        
    with pd.ExcelWriter(path3+file3, engine='openpyxl', mode='a') as writer: # Hoja [Rodal-Spp-N°Arb-ha]
        t26.to_excel(writer,sheet_name='Rodal-Spp-N°Arb-ha',index=True)
        
    with pd.ExcelWriter(path3+file3, engine='openpyxl', mode='a') as writer: # Hoja [Rodal-N°Parcelas]
        t27.to_excel(writer,sheet_name='RESUMEN PROCESO',index=True)

    #====================================================================

    # LEE LA HOJA EXCEL DE ESTADIGRAFOS Y LA FORMATEA
    file = path3+ file3
    wb = openpyxl.load_workbook(file)

    ws = wb['PARCELAS']                     # Lee la hoja 'Parcelas'

    wb.save(filename=file)
    wb.close()

    name_archivo = path3+file3
    wb = openpyxl.load_workbook(name_archivo)

    #-----------------------------------------------
    # # DEFINE HOJAS DE LA PLANILLA DE ESTADIGRAFOS
    ws1 = wb['PARCELAS']
    ws2 = wb['Predios']
    ws3 = wb['Rodales-Spp']
    ws4 = wb['N-Invent']
    ws5 = wb['Apla']
    ws6 = wb['Edad Invent']
    ws7 = wb['Rodal-Spp-N°Arb-ha']
    ws8 = wb['RESUMEN PROCESO']

    #-----------------------------------------------
    ws1.freeze_panes = ws['B2'] # Parcelas
    ws2.freeze_panes = ws['A2']
    ws3.freeze_panes = ws['B2'] # Rodales
    ws4.freeze_panes = ws['A2']
    ws5.freeze_panes = ws['A2']
    ws6.freeze_panes = ws['A2']
    ws7.freeze_panes = ws['A2']
    ws8.freeze_panes = ws['A2']

    #------------------------------------------------------
    # Formatea ws1, ws3 - las columnas con '#,##0.0         
    cols = ['Q','R','S','T','U','V','W','X','Y','Z','AA','AB','AC','AK','AL']
    format2(cols,ws1,1)

    cols = ['L','M','N','O','P','Q','R','S','T','U','W']
    format2(cols,ws3,1)
    #------------------------------------------------------
    # columnas con '#,##0  
    cols = ['A','B','K','L','M','N','O','P','AD']
    format2(cols,ws1,2)
    cols = ['A','I','J','K','V','W','Z']
    format2(cols,ws3,2)

    cols = ['D','E','F']
    format2(cols,ws2,2)

    cols = ['H','I']
    format2(cols,ws4,2)

    cols = ['G','H']
    format2(cols,ws5,2)

    cols = ['G','H']
    format2(cols,ws6,2)

    cols = ['G','H','I']
    format2(cols,ws7,2)
    #------------------------------------------------------
    # columnas con '#,##0.00  
    cols = ['Q']
    format2(cols,ws1,4)

    cols = ['K']
    format2(cols,ws3,4)
    #------------------------------------------------------

    ws1.sheet_view.zoomScale = 80 # Setea zoom
    ws2.sheet_view.zoomScale = 80 # Setea zoom
    ws3.sheet_view.zoomScale = 80 # Setea zoom
    ws4.sheet_view.zoomScale = 80 # Setea zoom
    ws5.sheet_view.zoomScale = 80 # Setea zoom
    ws6.sheet_view.zoomScale = 80 # Setea zoom
    ws7.sheet_view.zoomScale = 80 # Setea zoom
    ws8.sheet_view.zoomScale = 100 # Setea zoom

    # Formatea ws1,ws2,ws3,ws4,ws5 (header, centrado, letra)
    format1(ws1)
    format1(ws2)
    format1(ws3)
    format1(ws4)
    format1(ws5)
    format1(ws6)
    format1(ws7)
    format1(ws8)

    # Colorea con Azul oscuro la clave de rodal de Parcelas
    cols = ['E','F','G','H','I','J','K']        # Parcelas
    format3(cols,ws1)
    # Colorea con Azul oscuro la clave de rodal de Rodales
    cols = ['C','D','E','F','G','H','AL']      # Rodales
    format3(cols,ws3)

    # PINTA DE AMARILLO LAS LETRAS
    ws1['E1'].font = Font(color = "FFFF00",bold=True) # underline='double'
    ws1['F1'].font = Font(color = "FFFF00",bold=True)
    ws1['G1'].font = Font(color = "FFFF00",bold=True)
    ws1['H1'].font = Font(color = "FFFF00",bold=True)
    ws1['I1'].font = Font(color = "FFFF00",bold=True)
    ws1['J1'].font = Font(color = "FFFF00",bold=True)
    ws1['K1'].font = Font(color = "FFFF00",bold=True)

    ws3['C1'].font = Font(color = "FFFF00",bold=True)
    ws3['D1'].font = Font(color = "FFFF00",bold=True)
    ws3['E1'].font = Font(color = "FFFF00",bold=True)
    ws3['F1'].font = Font(color = "FFFF00",bold=True)
    ws3['G1'].font = Font(color = "FFFF00",bold=True)
    ws3['H1'].font = Font(color = "FFFF00",bold=True)

    # Colorea con celeste oscuro las columnas de Parcela y Rodales
    cols = ['A','B','C','D','L','M','N','O','P','Q','U','V','W','X','Y','Z','AD','AG','AH','AK','AL'] # Parcela
    format4(cols,ws1)
    cols = ['A','B','I','J','K','O','P','Q','R','T','U','V','W']  # Rodales
    format4(cols,ws3)

    # Agrega un indice secuencial en la columna 1 a cada hoja de 'Parcelas_Estadigrafos.xlsx'
    # indice(ws1) 
    indice(ws2)
    indice(ws3)
    indice(ws4)
    indice(ws5)
    indice(ws6)
    indice(ws7)
    indice(ws8)

    ws1['L1']= "N°_arb/Parc"
    ws1['M1']= "N°_Ht>0"
    ws1['N1']= "N°_HPoda"
    ws1['O1']= "N°arb/ha"
    ws1['P1']= "N°Varas/ha"
    ws1['Q1']= "N°Varas/arb"
    ws1['X1']= "Ht>0"
    ws1['AD1']= "Sup_Parcela(m2)"
    ws1['S1']= "CV%-DAP"
    ws1['T1']= "CV%-CEsb"
    ws1['A1']= "Id_Parc_Spp"

    ws3['A1']= "Id_Rod-Spp"
    ws3['B1']= "Clave_Rodal"
    ws3['K1']= "N°Varas/arb"
    ws3['M1']= "DMC"
    ws3['N1']= "AB"
    ws3['W1']= "N°Parc/Rodal-Spp"
    ws3['Y1']= "N°Parc/Rodal"

    # Estan corridos 1 columna a la derecha
    ws3['AA1']= "N° Spp/Rodal"
    ws3['AB1']= "N° Registros-Spp/Rodal"

    ws8['g1']= "N°Parc/Rodal"
    ws8['h1']= "N° Spp/Rodal"
    ws8['I1']= "N° Registros-Spp/Rodal"

    ws2['A1']= "Id"
    ws4['A1']= "Id"
    ws5['A1']= "Id"
    ws6['A1']= "Id"
    ws7['A1']= "Id"
    ws8['A1']= "Id"

    ws2.column_dimensions['B'].width = 25
    ws2.column_dimensions['C'].width = 11
    ws2.column_dimensions['D'].width = 22
    ws2.column_dimensions['E'].width = 24
    ws2.column_dimensions['F'].width = 11

    ws4.column_dimensions['C'].width = 25
    ws4.column_dimensions['E'].width = 22
    ws4.column_dimensions['F'].width = 9
    ws4.column_dimensions['G'].width = 11
    ws4.column_dimensions['H'].width = 20
    ws4.column_dimensions['I'].width = 11
    ws4.column_dimensions['J'].width = 11

    ws5.column_dimensions['C'].width = 25
    ws5.column_dimensions['E'].width = 22
    ws5.column_dimensions['G'].width = 20
    ws5.column_dimensions['H'].width = 11
    ws5.column_dimensions['I'].width = 11

    ws6.column_dimensions['B'].width = 11
    ws6.column_dimensions['C'].width = 25
    ws6.column_dimensions['E'].width = 22
    ws6.column_dimensions['G'].width = 23
    ws6.column_dimensions['H'].width = 11
    ws6.column_dimensions['I'].width = 11

    ws7.column_dimensions['B'].width = 20
    ws7.column_dimensions['C'].width = 10
    ws7.column_dimensions['E'].width = 6
    ws7.column_dimensions['G'].width = 8

    ws8.column_dimensions['B'].width = 20
    ws8.column_dimensions['C'].width = 10
    ws8.column_dimensions['E'].width = 6
    ws8.column_dimensions['G'].width = 14
    ws8.column_dimensions['H'].width = 14
    ws8.column_dimensions['I'].width = 21
    ws8.column_dimensions['K'].width = 40

    ws3.column_dimensions['A'].width = 12
    ws3.column_dimensions['B'].width = 40
    ws3.column_dimensions['C'].width = 10
    ws3.column_dimensions['D'].width = 16
    ws3.column_dimensions['E'].width = 6
    ws3.column_dimensions['F'].width = 9
    ws3.column_dimensions['G'].width = 8
    ws3.column_dimensions['H'].width = 18
    ws3.column_dimensions['I'].width = 8
    ws3.column_dimensions['J'].width = 9
    ws3.column_dimensions['K'].width = 11 
    ws3.column_dimensions['L'].width = 12
    ws3.column_dimensions['M'].width = 6
    ws3.column_dimensions['N'].width = 6
    ws3.column_dimensions['O'].width = 7
    ws3.column_dimensions['P'].width = 8
    ws3.column_dimensions['Q'].width = 7
    ws3.column_dimensions['R'].width = 8
    ws3.column_dimensions['S'].width = 6 #Hpoda
    ws3.column_dimensions['T'].width = 7 
    ws3.column_dimensions['U'].width = 19 
    ws3.column_dimensions['V'].width = 17
    ws3.column_dimensions['X'].width = 16 # 13
    ws3.column_dimensions['W'].width = 12
    ws3.column_dimensions['Y'].width = 15 # 20
    # ws3.column_dimensions['Z'].width = 14
    # ws3.column_dimensions['AA'].width = 21

    cols = ['H','I','J','K','L','M','N','O','P','Q','R','S','T','U','V','W','X','Y','Z','AA']
    format2(cols,ws7,2)

    for cell in ws7['B']:
        cell.alignment = Alignment(horizontal='left')
    for cell in ws7['D']:
        cell.alignment = Alignment(horizontal='left')
    for cell in ws8['B']:
        cell.alignment = Alignment(horizontal='left')
    for cell in ws8['D']:
        cell.alignment = Alignment(horizontal='left')

    for cell in ws1['F']:
        cell.alignment = Alignment(horizontal='left') 
    for cell in ws1['G']:
        cell.alignment = Alignment(horizontal='left')
    for cell in ws1['J']:
        cell.alignment = Alignment(horizontal='left')
    for cell in ws1['AI']:
        cell.alignment = Alignment(horizontal='left')
    for cell in ws1['AJ']:
        cell.alignment = Alignment(horizontal='left')

    for cell in ws3['B']:
        cell.alignment = Alignment(horizontal='left')
    for cell in ws3['D']:
        cell.alignment = Alignment(horizontal='left')

    for cell in ws3['H']: # Rodal
        cell.alignment = Alignment(horizontal='left')
    for cell in ws3['E']: #Spp
        cell.alignment = Alignment(horizontal='left')
            
    for cell in ws2['B']: # Predios
        cell.alignment = Alignment(horizontal='left')
    for cell in ws2['D']: # Predios
        cell.alignment = Alignment(horizontal='left')
    for cell in ws4['C']: # N-Invent
        cell.alignment = Alignment(horizontal='left')
    for cell in ws4['E']: # N-Invent
        cell.alignment = Alignment(horizontal='left')
    for cell in ws5['C']: # APLA
        cell.alignment = Alignment(horizontal='left')
    for cell in ws5['E']: # APLA
        cell.alignment = Alignment(horizontal='left')
    for cell in ws6['C']: # Edad Invent
        cell.alignment = Alignment(horizontal='left')
    for cell in ws6['E']: # Edad Invent
        cell.alignment = Alignment(horizontal='left')
                    
    # Delete columna repetida  
    ws3.delete_cols(26) 


    # In[ ]:


    # ws8 RESUMEN
    ws8['K1']= "RESUMEN" ; ws8['K1'].fill  = color1c
    ws8['L1'].value = ''            # Set the value you want
    ws8['L1'].fill = color1c        # Apply the fill color

    ws8['K2']='Numero de Inventarios : '     ; ws8['L2']=str(n_inv)     ; ws8['L2'].alignment=Alignment(horizontal='center') 
    ws8['K3']='Numero de Nombres Predios : ' ; ws8['L3']=str(n_pred)    ; ws8['L3'].alignment=Alignment(horizontal='center')
    ws8['K4']='Numero de Codigos predios : ' ; ws8['L4']=str(n_id)      ; ws8['L4'].alignment=Alignment(horizontal='center')
    ws8['K5']='Numero Maximo de de Especies : '; ws8['L5']=str(n_spp)   ; ws8['L5'].alignment=Alignment(horizontal='center')
    ws8['K6']='Numero de Años de Plantacion : ' ; ws8['L6']=str(n_apla) ; ws8['L6'].alignment=Alignment(horizontal='center')
    ws8['K7']='Numero de Edades : '             ; ws8['L7']=str(n_edad) ; ws8['L7'].alignment=Alignment(horizontal='center')
    ws8['K8']='Numero de Rodales : '            ; ws8['L8']=str(n_rod1) ; ws8['L8'].alignment=Alignment(horizontal='center')
    ws8['K9']='Numero de Parcelas con 1 o mas Spp : '; ws8['L9']=str(n_parc1); ws8['L9'].alignment=Alignment(horizontal='center')
    ws8['K10']='Numero de Arboles : '            ; ws8['L10']=str(n_arb)  ; ws8['L10'].alignment=Alignment(horizontal='center')

    for cell in ws8['K']:
        cell.font = Font(bold=True)

    #set_border(ws8, 'I20:J29') # PONE UN BORDE FINO


    # In[ ]:


    #----------------------------------------------------------------
    # # #Conaf imprime formato - conaf23
    cols = ['AN']
    format2(cols,ws1,1)
    ws1['AN1']= "Vol/ha"

    cols = ['X']
    format2(cols,ws3,1)
    ws3['X1']= "Vol/ha"
    #----------------------------------------------------------------


    # In[ ]:


    wb.save(filename=path3+file3)
    wb.close()

    ahora = datetime.now()
    t_proc5 = ahora.strftime("%d-%m-%y %H:%M:%S")
    t_proc5= '4/5 Calyper_Estadigrafos   : ' + t_proc5


    # In[ ]:


    # CONAF============================================================================================
    # MUEVE COLUMNAS
    from openpyxl.utils import get_column_letter
    from copy import copy
    # Load the workbook
    wb = load_workbook(path3 + file3)

    def move_column(sheet_name, column_to_move, destination_position):
        
        worksheet = wb[sheet_name]  # Columna a Insertar
        worksheet.insert_cols(destination_position)

        # Specify the source and target worksheet
        source_ws = wb[sheet_name]
        target_ws = wb[sheet_name]

        # Read the data from the source column
        source_column_data = []
        for cell in source_ws[column_to_move]:
            source_column_data.append(cell.value)

        # Insert the column data at the desired position in the target worksheet
        for i, value in enumerate(source_column_data, start=1):
            target_ws.cell(row=i, column=destination_position, value=value)

        # Copy formatting from source column to target column
        source_column = source_ws[column_to_move]
        target_column_letter = get_column_letter(destination_position)
        for source_cell, target_cell in zip(source_column, target_ws[target_column_letter]):
            target_cell.font = copy(source_cell.font)
            target_cell.border = copy(source_cell.border)
            target_cell.fill = copy(source_cell.fill)
            target_cell.number_format = copy(source_cell.number_format)
            target_cell.protection = copy(source_cell.protection)
            target_cell.alignment = copy(source_cell.alignment)

        # Delete the source column
        source_ws.delete_cols(source_column[0].column)    

    # Save the workbook
    #----------------------------------------------------------------
    move_column('PARCELAS', 'G' , 12)
    move_column('PARCELAS', 'AO', 12)

    # move_column('Rodales' , 'Z' , 9)
    move_column('Rodales-Spp' , 'E' , 9)
    move_column('Rodales-Spp' , 'Y' , 9)

    ws1 = wb['PARCELAS']
    ws3 = wb['Rodales-Spp']
    ws1.delete_cols(2)
    ws1.delete_cols(35,2)


    # In[ ]:


    # RUTINA PARA AJUSTAR EL ANCHO DE LAS COLUMNAS DE LA PLANILLA DE SALIDA
    # Measure header widths
    header_widths = []
    for column_cells in ws1.iter_cols(min_row=1, max_row=1):
        max_length = 0
        for cell in column_cells:
            if cell.value:
                max_length = max(max_length, len(str(cell.value)))
        # Add some padding to the measured width
        header_widths.append(max_length + 2)

    # Adjust column widths
    for i, width in enumerate(header_widths, start=1):
        column_letter = get_column_letter(i)
        ws1.column_dimensions[column_letter].width = width


    # In[ ]:


    comment = Comment('En esta columna se creo un numero secuencial unico \
    de 1 a n para facilitar la identificacion de las Parcelas, lo que es util para analizar los graficos.\
    (Este numero no tiene ninguna relacion con el numero original de parcela de terreno).','')
    ws1["A1"].comment = comment ; comment.width = 500 ; comment.height = 100

    comment = Comment('Las columnas Marca_min y Marca_max corresponden a la Marca de Raleo o Poda que permite \
    obtener reportes de los arboles raleados (podados) o no raleados (no podados).\
    (La Marca_min puede ser solo 0 - La Marca_max puede ser 0 o 1).','')
    ws1["AE1"].comment = comment ; comment.width = 500 ; comment.height = 90
    ws1["AF1"].comment = comment ; comment.width = 500 ; comment.height = 90

    ws1["L1"].comment = Comment('N° de arboles por parcela (Ver la superficie de parcela en la columna AD).','')
    ws1["L1"].comment.width = 200  ; ws1["L1"].comment.height = 100  

    ws1["M1"].comment = Comment('N° de alturas medidas por parcela.','')
    ws1["N1"].comment = Comment('N° de arboles podados medidos por parcela.','')
    ws1["O1"].comment = Comment('N° de arboles por hectarea.','')

    ws1["P1"].comment = Comment('N° de vastagos---- o varas por ha si el bosque es de Regeneracion Natural o Monte Bajo.','')
    ws1["P1"].comment.width = 200  ; ws1["P1"].comment.height = 100 

    ws1["Q1"].comment = Comment('N° de vastagos o varas por arbol si el bosque es de Regeneracion Natural o Monte Bajo.','')
    ws1["Q1"].comment.width = 200  ; ws1["Q1"].comment.height = 100 

    ws1["S1"].comment = Comment('Coeficiente de variacion (%) del DAP - Permite detectar parcelas con alta variabilidad.','')
    ws1["S1"].comment.width = 200  ; ws1["S1"].comment.height = 100
    ws1["T1"].comment = Comment('Coeficiente de variacion (%) del Coef. de Esbeltez (Ht/DAP) - \
    Permite detectar parcelas con alta variabilidad.','')
    ws1["T1"].comment.width = 200  ; ws1["T1"].comment.height = 100 

    ws1["U1"].comment = Comment('Alturas medias de los 100 arboles mas altos (m).','')
    ws1["V1"].comment = Comment('Indice de Sitio segun la Edad Clave definida para especie (m).','')
    ws1["W1"].comment = Comment('Alturas medias estimadas para todos los arb. de la parcela calculadas por el modelo de regresion \
    DAP-H seleccionado.','')
    ws1["X1"].comment = Comment('Alturas medias reales medidas en las parcelas.','')
    ws1["AI1"].comment= Comment('Area Basal (m2/ha).','')
    ws1["AJ1"].comment= Comment('Diametro medio cuadratico (cm).','')
    #ws1["AK1"].comment= Comment('Id_parcela.','')
    ws1['AK1']= "Id_Parc_Spp"


    # In[ ]:


    #-------------------------------------------------------------------------------------------
    comment = Comment('Numeracion de Rodales: A esta columna se le asigno una numeracion secuencial unica de 1 a n \
    para facilitar la identificacion de cada valor en los graficos.','')
    ws3["A1"].comment = comment ; comment.width = 400 ; comment.height = 100

    ws3["U1"].comment = Comment('N° de alturas promedio medidas por parcela-rodal.','')
    ws3["V1"].comment = Comment('N° de arboles promedio medidos por parcela-rodal.','')
    ws3["W1"].comment = Comment('N° de arboles medidos por rodal.','')
    ws3["X1"].comment = Comment('N° de parcelas en que una especie esta presente por rodal.','')
    ws3["Y1"].comment = Comment('N° de parcelas realizadas por rodal.','')
    #--------------------------------------------------------------------------------------------

    ws3.column_dimensions['Z'].width = 14
    ws3.column_dimensions['AA'].width = 21


    # In[ ]:


    # # Setea anchos de columnas que no se ajustaron bien
    ws1['AK1']= "Id_Parc_Spp"
    ws1.column_dimensions['C'].width = 12
    ws1.column_dimensions['E'].width = 20
    ws1.column_dimensions['J'].width = 15
    ws1.column_dimensions['R'].width = 6
    ws1.column_dimensions['V'].width = 6
    ws1.column_dimensions['AE'].width = 12
    ws1.column_dimensions['AF'].width = 11
    ws1.column_dimensions['AG'].width = 15
    ws1.column_dimensions['AH'].width = 15
    ws1.column_dimensions['AI'].width = 6
    ws1.column_dimensions['AJ'].width = 7
    ws1.column_dimensions['AK'].width = 12

    sheet       =  wb['PARCELAS'] 
    sheet.title = 'PARCELAS-Spp'

    wb.save(path3 + file3)
    # # CONAF=================================================================================================


    # In[ ]:


    def Escala(d_DAP_max,h_Ht_max):
        # Genera los rotulos de los ejes DAP-H
        plt.ioff()

        if   d_DAP_max <= 20  : x_graf= [0,10,20]                          ; xx1=20
        elif d_DAP_max <= 30  : x_graf= [0,10,20,30]                       ; xx1=30  
        elif d_DAP_max <= 40  : x_graf= [0,10,20,30,40]                    ; xx1=40
        elif d_DAP_max <= 50  : x_graf= [0,10,20,30,40,50]                 ; xx1=50
        elif d_DAP_max <= 60  : x_graf= [0,10,20,30,40,50,60]              ; xx1=60
        elif d_DAP_max <= 70  : x_graf= [0,10,20,30,40,50,60,70]           ; xx1=70
        elif d_DAP_max <= 80  : x_graf= [0,10,20,30,40,50,60,70,80]        ; xx1=80
        elif d_DAP_max <= 100 : x_graf= [0,10,20,30,40,50,60,70,80,90,100] ; xx1=100
        elif d_DAP_max <= 200 : x_graf= [0,10,20,30,40,50,60,70,80,90,100,150,200] ; xx1=200
        elif d_DAP_max >  200 : x_graf= [0,10,20,30,40,50,60,70,80,90,100,150,200] ; xx1=d_DAP_max+20

        if   h_Ht_max <= 20  : y_graf= [0,10,20]                           ; yy1=20
        elif h_Ht_max <= 30  : y_graf= [0,10,20,30]                        ; yy1=30
        elif h_Ht_max <= 40  : y_graf= [0,10,20,30,40]                     ; yy1=40
        elif h_Ht_max <= 50  : y_graf= [0,10,20,30,40,50]                  ; yy1=50
        elif h_Ht_max <= 60  : y_graf= [0,10,20,30,40,50,60]               ; yy1=60
        elif h_Ht_max <= 70  : y_graf= [0,10,20,30,40,50,60,70]            ; yy1=70
        elif h_Ht_max <= 80  : y_graf= [0,10,20,30,40,50,60,70,80]         ; yy1=80
        elif h_Ht_max <= 200 : y_graf= [0,10,20,30,40,50,60,70,80,90,100,150,200]  ; yy1=100
        elif h_Ht_max > 200 : y_graf= [0,10,20,30,40,50,60,70,80,90,100,150,200]   ; yy1=h_Ht_max+20
        
        return xx1, x_graf, yy1, y_graf


    # In[ ]:


    #-----------------------------------------------------------------------------
    # GRAFICOS CONAF dani21
    #-----------------------------------------------------------------------------


    # In[ ]:


    #-----------------------------------------------------------------------------
    # CALIPER_Graficos_v01 - PP4
    #-----------------------------------------------------------------------------
    if op_graf_2 == 'si' or op_graf_3 == 'si':
        ahora = datetime.now()
        tt = ahora.strftime("%d-%m-%y %H:%M:%S")
    #-----------------------------------------------------------------------------

    def grouper(iterable, n, fillvalue=None): # Rutina para generar pdf por paginas
        from itertools import zip_longest
        args = [iter(iterable)] * n
        return zip_longest(*args, fillvalue=fillvalue)

    N_plots_per_page = 20

    #---------------------------------------------------------------
    # df210 : df QUE TIENE TODOS LOS ARBOLES

    # Arboles con alturas de terreno
    df01 = df210[df210.Ht > 0][['Clave_Rodal','Clave_Rodal1','Clave_Parcela2','Parcela','Spp','DAP', 'Ht']].copy()  
    # Arboles-spp sin ninguna altura sum(ht)=0
    df02 = df210.groupby(['Clave_Rodal','Clave_Rodal1','Clave_Parcela2','Parcela','Spp'], as_index=False)['Ht'].sum() 
    df03 = df02[df02['Ht'] == 0]  # Selecciona Arboles-spp sin ninguna altura sum(ht)=0
    df03['DAP'] = 0
    df0 = pd.concat([df03, df01], ignore_index=True)

    df0 = df0.sort_values(['Clave_Rodal1','Parcela','Spp'])
    #df0['id'] = range(1, len(df0) + 1) # Genera numero secuencial

    df0['id'] = (df0['Clave_Rodal'] != df0['Clave_Rodal'].shift()).cumsum()

    df0['id'] = df0['id'].astype(str) + '-' + df0['Clave_Parcela2'].astype(str) + '-' + df0['Spp'].astype(str)

    #---------------------------------------------------------------

    # LEE ARCHIVO DE PARCELAS - x6 y df1 : '(5)-Parcelas_Estadigrafos.csv'
    df1 =  pd.read_csv(path3 + file2, low_memory=False)
    DAP_max = df1["DAP"].max()  # x6=Parcelas
    Ht_max  = df1["H_100"].max()
    #---------------------------------------------------------------

    # if DAP_max > 50 : xx1=100
    # else:
    #     xx1=50
        
    # if Ht_max  > 50 : yy1=80
    # else:
    #     yy1=50

    Nz='N'+ u'\N{DEGREE SIGN}' # Para imprimir el caracter °

    xx1, x_graf, yy1, y_graf, = Escala(DAP_max,Ht_max)   #  # Define labels de las escalas

    # Los graficos son para las parcelas a nivel de rodal

    Dens_max      = df1["Dens"].max()
    #DAP_max       = df1["DAP"].max()
    ABA_max       = df1["ABA"].max()
    #Ht_max        = df1["H_100"].max()  
    HPoda_max     = df1["HPoda"].max()
    Narb_parc_max = df1["Narb_parc"].max()
    Sup_max       = df1["Sup_Parc_m2_min"].max()

    if Dens_max <  1000                        : Dens_max1 = 1000
    elif Dens_max >  1000 and Dens_max <= 1500 : Dens_max1 = 1500 
    elif Dens_max >  1500 and Dens_max <= 2000 : Dens_max1 = 2000
    elif Dens_max >  2000                      : Dens_max1 = 3000

    if Ht_max   <= 40                 : Ht_max1=40
    elif Ht_max >  40 and Ht_max<= 50 : Ht_max1=50
    elif Ht_max >  50 and Ht_max<= 60 : Ht_max1=60
    elif Ht_max >  60 and Ht_max<= 80 : Ht_max1=80
    elif Ht_max > 100                 : Ht_max1=100 
        
    if DAP_max   <= 40                  : DAP_max1=40
    elif DAP_max >  40 and DAP_max<= 50 : DAP_max1=50 
    elif DAP_max >  50 and DAP_max<= 60 : DAP_max1=60
    elif DAP_max >  60 and DAP_max<= 80 : DAP_max1=80
    elif DAP_max >  80 and DAP_max<= 100: DAP_max1=100
    elif DAP_max > 100                  : DAP_max1=150 

    if   HPoda_max == 0                      : HPoda_max1=10
    elif HPoda_max >  0 and HPoda_max  <= 10 : HPoda_max1=10 
    elif HPoda_max >  10 and HPoda_max <= 15 : HPoda_max1=15 
    elif HPoda_max >  15                     : HPoda_max1=20 
        
    if   Narb_parc_max <= 10                         : Narb_parc_max1 = 20
    elif Narb_parc_max >  10 and Narb_parc_max <= 30 : Narb_parc_max1 = 30
    elif Narb_parc_max >  30 and Narb_parc_max <= 50 : Narb_parc_max1 = 50
    elif Narb_parc_max >  50                         : Narb_parc_max1 = 100

    # N° de parcelas por rodal
    n_rod = len(df1.Clave_Rodal.unique())
    n_parc_max = len(df1.Clave_Rodal)

    #ROD=str(n_rod)     +' rodales'
    #PAR=str(n_parc_max)+' parcelas'
    ROD=str(n_rod1)  + ' rodal(es)'
    PAR=str(n_parc1) + ' parcelas'

    t1= df1.groupby('Clave_Rodal').agg({'Clave_Rodal':['count']}).reset_index()
    t1.columns = ['Clave_Rodal','count'] # Genera df agregando 'count'

    # aux_df = df1[['Clave_Rodal','Id_Rod']].drop_duplicates()
    # t1 =pd.merge(t1,aux_df,on=['Clave_Rodal'],how ='left')

    # t1[['Clave_Rodal','count']] # Lista columnas
    n_rod_max = t1["count"].max()
    if n_rod_max <= 20                         : n_rod_max1 = 20   
    elif n_rod_max >  20 and n_rod_max <=  30  : n_rod_max1 = 30 
    elif n_rod_max >  30 and n_rod_max <=  50  : n_rod_max1 = 50  
    elif n_rod_max >  50 and n_rod_max <= 100  : n_rod_max1 = 120   
    elif n_rod_max >  100                      : n_rod_max1 = 200 


    # In[ ]:


    # GRAFICA POR PARCELA LA RELACION DAP-ALTURA (Ht>0)
    #dani21
    plt.ioff()

    DAP_maxi = df0["DAP"].max()
    Ht_maxi  = df0["Ht"].max()

    xx1, x_graf, yy1, y_graf, = Escala(DAP_maxi,Ht_maxi)   # Define labels de las escalas

    if op_graf_3 == 'si': 
        
        print(' (5/6) Graficos de DAP-Altura por parcela     ' + str(tt)) 
        
        label1='Relacion DAP(cm)-Altura (m) por parcela - [ Archivo Inventario : '+newdir+'.xlsx ] - ( ' + str(n_arb) +\
        ' arboles - ' + PAR + ' - ' + ROD + ' )'
        
    #   label1='Relacion DAP(cm)-Altura por parcela - ' + newdir
        hy = 0.995 # a menor valor mas abajo el titulo       
    #    farm = df0.iat[0,2] 
        
        pdf = matplotlib.backends.backend_pdf.PdfPages(path3 + '(8)-Graficos_Parcelas_DAP-H____( ' + newdir + '.pdf')

        for cols in grouper(df0["id"].unique(),N_plots_per_page):
            plt.ioff()
            g3= sns.FacetGrid(df0, col="id", col_wrap=4, height=5,sharex=False, sharey=False,col_order=cols,dropna=False)\
            .set(xlim=(0,xx1),ylim=(0,yy1),xticks=x_graf, yticks=y_graf) 

            g3.fig.suptitle(label1, fontsize=14, weight='bold', y=hy )
            g3.map(sns.lineplot, "DAP", "Ht" , color="red", marker='o', linestyle='',markersize=7)

            pdf.savefig()
            plt.close()

        pdf.close()
        
    plt.close()


    # In[ ]:


    def eje_x_rod_bar(n_rod):
        # Define el tamaño de los ticks X          
        if n_rod <= 50:
            plt.xticks(size=14,fontweight='bold',rotation=0)
            x_ticks = np.arange(0, n_rod, 1)
            plt.xticks(x_ticks)
        elif n_rod> 50 and n_rod <= 100:
            plt.xticks(size=11,fontweight='bold',rotation=90)
            x_ticks = np.arange(0, n_rod, 1)
            plt.xticks(x_ticks)
        elif n_rod> 100 and n_rod <= 500:
            plt.xticks(size=11,fontweight='bold',rotation=90)
            x_ticks = np.arange(-1, n_rod, 10)
            plt.xticks(x_ticks)
        elif n_rod> 500 and n_rod <= 3000:
            plt.xticks(size=9,fontweight='bold',rotation=90)
            x_ticks = np.arange(-1, n_rod, 50)
            plt.xticks(x_ticks)
        elif n_rod> 3000:
            plt.xticks(size=6,fontweight='bold',rotation=90)
            x_ticks = np.arange(-1, n_rod, 100)
            plt.xticks(x_ticks)
            
    def eje_x_rod_line(n_rod):
        # Define el tamaño de los ticks X          
        if n_rod <=50:
            plt.xticks(size=12,fontweight='bold',rotation=0)
            x_ticks = np.arange(0, n_rod+1, 1)
            plt.xticks(x_ticks)
        elif n_rod> 50 and n_rod <= 100:
            plt.xticks(size=10,fontweight='bold',rotation=90)
            x_ticks = np.arange(0, n_rod+1, 1)
            plt.xticks(x_ticks)       
        elif n_rod> 100 and n_rod <= 500:
            plt.xticks(size=13,fontweight='bold',rotation=90)
            x_ticks = np.arange(0, n_rod+1, 20)
            plt.xticks(x_ticks)
        elif n_rod> 500 and n_rod <= 3000:
            plt.xticks(size=9,fontweight='bold',rotation=90)
            x_ticks = np.arange(0, n_rod+1, 50)
            plt.xticks(x_ticks)
        elif n_rod> 3000:
            plt.xticks(size=5,fontweight='bold',rotation=90)
            x_ticks = np.arange(0, n_rod+1, 100)
            plt.xticks(x_ticks)
        


    # In[ ]:


    def customize_plot_ticks(angulo):
        """
        Customize tick marks and labels for a given matplotlib axis.

        Parameters:
        - ax (matplotlib.axis.Axis): The axis object to customize.
        """
        # Get the positions of the x tick labels
        xtick_positions = ax.get_xticks()

        # Set the tick marks to align with the left edge of the plot
        ax.set_xticks(xtick_positions)
    #    ax.set_xticklabels(ax.get_xticklabels(), rotation=angulo, ha='right', fontsize=12)  # Adjust fontsize as needed
        ax.set_xticklabels(ax.get_xticklabels(), rotation=angulo, ha='right', fontsize=8)  # Adjust fontsize as needed

        # Add tick marks for x ticks and make them longer, manage x ticks size
        ax.tick_params(axis='x', which='both', bottom=True, length=5, labelsize=12)  # Adjust labelsize as needed

        # Manage y ticks size
        # ax.tick_params(axis='y', labelsize=12)  # Adjust labelsize as needed
        
        # Show the plot
        plt.tight_layout()  # Adjust the layout to prevent overlapping


    # In[ ]:





    # In[ ]:


    # GENERA GRAFICOS DE ESTADIGRAFOS PARA CADA RODAL -dd1

    if np_spp >= 120                   : z1=4
    if np_spp >= 100 and np_spp < 120  : z1=5
    if np_spp >=  80 and np_spp < 100  : z1=6
    if np_spp >=  60 and np_spp <  80  : z1=7
    if np_spp >=  30 and np_spp <  60  : z1=8
    if np_spp >=   0 and np_spp <  30  : z1=11

    if n_rod <= 5 : n_rod=5 # Genera un numero minimo de rodales para que aparezcan en el grafico.
            
    if op_graf_2 == 'si':

        print(' (6/6) Graficos de Estadigrafos               ' + str(tt)) 
    #---------------------------------------------------------------
    # (1a) - BOXPLOT de DAP por RODAL - DAP en eje y
    #---------------------------------------------------------------
        sns.set(style="whitegrid") # genera grilla horizontal
        # sns.set() # Colorea con fondo celeste
        plt.figure(figsize=(20,10))
    
        df1 = df1.sort_values(['Clave_Rodal'],ascending = [True])
        
    #    df1['Ht'] = df1['Ht'].fillna(0)  # En caso que haya valores en blanco
    #    df1 = df1.fillna(0)
            
        df1['Clave_Rodal'] =  df1['Id_Rod'].astype(str) + '-' + df1['Clave_Rodal']

        ax = sns.boxplot(x=df1["Clave_Rodal"],y=df1["DAP"], color="lightblue",\
                        showmeans=True,meanprops={"marker":"o","markerfacecolor":"red",\
                        "markeredgecolor":"black","markersize":"9"})
        ax = sns.stripplot(x=df1["Clave_Rodal"],y=df1["DAP"],color='black',size=15,alpha=0.3,data=df1)

        ax.yaxis.grid(True) # Hide the horizontal gridlines
        ax.xaxis.grid(True) # Show the vertical gridlines

        ax.set(ylim=(0, DAP_max1));
        plt.yticks(size=15,fontweight='bold',rotation=0)
        
        ax.set_title('(1) - BOXPLOT - DAP(cm) medio por RODAL    ( '+
                    ROD + ' - ' + PAR + ' - ' + str(n1) +' arb )',fontsize=20,fontweight='bold')
        ax.set_xlabel('Id_Rodal-Spp',fontsize=20,fontweight='bold') 
        ax.set_ylabel('DAP (cm)',fontsize=20,fontweight='bold')
        
        plt.yticks(size=20,fontweight='bold',rotation=0)
        plt.xticks(size=z1,fontweight='bold',rotation=45, ha='right')
        plt.tick_params(axis='x', which='both', bottom=True, top=False, labelbottom=True)
        
    #     #-------------------------------------------------------------------------------
    #     # Define el tamaño de los ticks X de RODALES
    #     eje_x_rod_bar(n_rod)   # CALL DEF   # CONAF-GRAF
    #     customize_plot_ticks(35)
    #     #-------------------------------------------------------------------------------
        plt.tight_layout()
        plt.savefig(path3+'Graf1.pdf')
        plt.close()

    #---------------------------------------------------------------
    # (2) -BOXPLOT de Altura por RODAL - Altura en eje y
    #---------------------------------------------------------------
        sns.set(style="whitegrid")
        plt.figure(figsize=(20,10))

        ax = sns.boxplot(x=df1["Clave_Rodal"],y=df1["Ht"], color="lightblue",\
                        showmeans=True,meanprops={"marker":"o","markerfacecolor":"red",\
                        "markeredgecolor":"black","markersize":"9"})
        ax = sns.stripplot(x=df1["Clave_Rodal"],y=df1["Ht"],color='black',size=15,alpha=0.3,data=df1)

        ax.set(ylim=(0, Ht_max1));
    #    ax.set(xlim=(-0.5, n_rod));

        ax.yaxis.grid(True) # Hide the horizontal gridlines
        ax.xaxis.grid(True) # Show the vertical gridlines

        ax.set_title('(2) - BOXPLOT - Altura media real (m) por RODAL    ( '+
                    ROD + ' - ' + PAR + ' - ' + str(n1) +' arb )',fontsize=20,fontweight='bold')
        ax.set_xlabel('Id_Rodal-Spp',fontsize=20,fontweight='bold');
        ax.set_ylabel('Altura (m)',fontsize=20,fontweight='bold')

        plt.yticks(size=20,fontweight='bold',rotation=0)
        plt.xticks(size=z1,fontweight='bold',rotation=45, ha='right')
        plt.tick_params(axis='x', which='both', bottom=True, top=False, labelbottom=True)
        
    #     #-------------------------------------------------------------------------------
    #     # Define el tamaño de los ticks X de RODALES
    #     eje_x_rod_bar(n_rod)  # CALL DEF
    #     customize_plot_ticks(35)
    #     #-------------------------------------------------------------------------------
        plt.tight_layout()
        plt.savefig(path3+'Graf2.pdf')
        plt.close()

    #---------------------------------------------------------------
    # (3) - BOXPLOT de Altura de Poda por RODAL - HPoda en eje y
    #---------------------------------------------------------------
        sns.set(style="whitegrid")
        plt.figure(figsize=(20,10))

        ax = sns.boxplot(x=df1["Clave_Rodal"],y=df1["HPoda"], color="lightblue",\
                        showmeans=True,meanprops={"marker":"o","markerfacecolor":"red",\
                        "markeredgecolor":"black","markersize":"9"})
        ax = sns.stripplot(x=df1["Clave_Rodal"],y=df1["HPoda"],color='black',size=15,alpha=0.3,data=df1)

        ax.set(ylim=(0, HPoda_max1));
    #    ax.set(xlim=(-0.5, n_rod));

        ax.yaxis.grid(True) # Hide the horizontal gridlines
        ax.xaxis.grid(True) # Show the vertical gridlines

        ax.set_title('(3) - BOXPLOT - Altura Poda (m) media por RODAL    (  '+
                    ROD + ' - ' + PAR + ' - ' + str(n1) +' arb )',fontsize=20,fontweight='bold')
        
        ax.set_xlabel('Id_Rodal-Spp',fontsize=20,fontweight='bold');
        ax.set_ylabel('Altura de Poda (m)',fontsize=20,fontweight='bold')

        #ax.tick_params(labelsize=30) # Todos los ejes
        plt.yticks(size=20,fontweight='bold',rotation=0)
        plt.xticks(size=z1,fontweight='bold',rotation=45, ha='right')
        plt.tick_params(axis='x', which='both', bottom=True, top=False, labelbottom=True)
        
    #     #-------------------------------------------------------------------------------
    #     # Define el tamaño de los ticks X de RODALES
    #     eje_x_rod_bar(n_rod)  # CALL DEF
    #     customize_plot_ticks(35)
    #     #-------------------------------------------------------------------------------
        plt.tight_layout()
        plt.savefig(path3+'Graf3.pdf')
        plt.close()

    #---------------------------------------------------------------
    # (4) -BOXPLOT de Densidad por RODAL - Dens en eje y
    #---------------------------------------------------------------
        sns.set(style="whitegrid")
        plt.figure(figsize=(20,10))

        ax = sns.boxplot(x=df1["Clave_Rodal"],y=df1["Dens"], color="lightblue",\
                        showmeans=True,meanprops={"marker":"o","markerfacecolor":"red",\
                        "markeredgecolor":"black","markersize":"9"})
        ax = sns.stripplot(x=df1["Clave_Rodal"],y=df1["Dens"],color='black',size=15,alpha=0.3,data=df1)

        ax.set(ylim=(0, Dens_max1));
    #    ax.set(xlim=(-0.5, n_rod));

        ax.yaxis.grid(True) # Hide the horizontal gridlines
        ax.xaxis.grid(True) # Show the vertical gridlines

        ax.set_title('(4) - BOXPLOT - Densidad media por RODAL    (  '+
                    ROD + ' - ' + PAR + ' - ' + str(n1) +' arb )',fontsize=20,fontweight='bold')
        ax.set_xlabel('Id_Rodal-Spp',fontsize=20,fontweight='bold');
        ax.set_ylabel(Nz + ' Arboles/ha',fontsize=20,fontweight='bold')

        #ax.tick_params(labelsize=30) # Todos los ejes
        plt.yticks(size=20,fontweight='bold',rotation=0)
        plt.xticks(size=z1,fontweight='bold',rotation=45, ha='right')
        plt.tick_params(axis='x', which='both', bottom=True, top=False, labelbottom=True)

    #     #-------------------------------------------------------------------------------
    #     # Define el tamaño de los ticks X de RODALES   
    #     eje_x_rod_bar(n_rod)
    #     customize_plot_ticks(35)
    #     #-------------------------------------------------------------------------------
        plt.tight_layout()
        plt.savefig(path3+'Graf4.pdf')
        plt.close()

    #---------------------------------------------------------------
    # (5) - DAP medio por ID-RODAL
    #---------------------------------------------------------------
        sns.set(style="whitegrid")
    #    plt.figure(figsize=(10,5))
        plt.figure(figsize=(20,10))

    #    ax = sns.lineplot(x=df1.Id_Rod, y=df1.DAP,label=ROD,ci='sd')
        ax = sns.lineplot(x=df1.Clave_Rodal, y=df1.DAP,label=ROD,ci='sd')
        
    #    ax.set(xlim=(0, n_rod));
        ax.set(ylim=(0, DAP_max1));

        ax.set_title('(5) - DAP(cm) medio por RODAL (Desv St)    ( ' +
                    ROD + ' - ' + PAR + ' - ' + str(n1) +' arb )',fontsize=20,fontweight='bold')
        ax.set_xlabel('Id_Rodal-Spp',fontsize=20,fontweight='bold');
        ax.set_ylabel('DAP (cm)',fontsize=20,fontweight='bold')

        plt.yticks(size=20,fontweight='bold',rotation=0)
        plt.xticks(size=z1,fontweight='bold',rotation=45, ha='right')
        plt.tick_params(axis='x', which='both', bottom=True, top=False, labelbottom=True)

    #     #-------------------------------------------------------------------------------
    #     # Define el tamaño de los ticks X de RODALES  
    #     eje_x_rod_line(n_rod)
    #     customize_plot_ticks(35)
    #     #-------------------------------------------------------------------------------
        plt.tight_layout()
        plt.savefig(path3+'Graf5.pdf')
        plt.close()
        
    #---------------------------------------------------------------
    # (5a) - AREA BASAL por ID-RODAL
    #---------------------------------------------------------------
        sns.set(style="whitegrid")
    #    plt.figure(figsize=(10,5))
        plt.figure(figsize=(20,10))

    #    ax = sns.barplot(x=df1.Id_Rod, y=df1.ABA , label='ISitio', ci='sd', color='lightblue',edgecolor='black')
        ax = sns.lineplot(x=df1.Clave_Rodal, y=df1.ABA , label='ISitio', ci='sd', color='red', linewidth = 2)

        if ABA_max > 100: ax.set(ylim=(0, 200))
        else:
            ax.set(ylim=(0, 100))
        
    #    ax.set(xlim=(0, n_rod))

        ax.set_title('(5a) - AREA BASAL (m2/ha) por RODAL (Desv St)    ( ' + 
                    ROD + ' - ' + PAR + ' - ' + str(n1) +' arb )',fontsize=20,fontweight='bold')
            
        ax.set_xlabel('Id_Rodal-Spp',fontsize=20,fontweight='bold');
        ax.set_ylabel('Area Basal (m2/ha)',fontsize=20,fontweight='bold')

        plt.yticks(size=20,fontweight='bold',rotation=0)
        plt.xticks(size=z1,fontweight='bold',rotation=45, ha='right')
        plt.tick_params(axis='x', which='both', bottom=True, top=False, labelbottom=True)
        
    #     #-------------------------------------------------------------------------------
    #     # Define el tamaño de los ticks X de RODALES   
    #     eje_x_rod_line(n_rod)
    #     customize_plot_ticks(35)
    #     #-------------------------------------------------------------------------------
        plt.tight_layout()
        plt.savefig(path3+'Graf5a.pdf')
        plt.close()

    #---------------------------------------------------------------
    # (6) - Ht media por ID-RODAL
    #---------------------------------------------------------------
        sns.set(style="whitegrid")
    #    plt.figure(figsize=(10,5))
        plt.figure(figsize=(20,10))
    
        ax = sns.lineplot(x=df1.Clave_Rodal, y=df1.H_100, ci=None , color='red')
        ax = sns.lineplot(x=df1.Clave_Rodal, y=df1.Ht   , ci='sd' , color='black')

    #    ax.legend(labels=["H100", "Altura media"])
    # linestyle = '-', '--', '-.', ':', 'None', ' ', '', 'solid', 'dashed', 'dashdot', 'dotted'
    
        if Ht_max1 > 50 : 
            valor_H = 70
        else:
            valor_H = 50

        ax.set(ylim=(0, valor_H ));
    #   ax.set(ylim=(0, Ht_max1));  

        ax.set_title('(6) -  Alt. Dominante (H_100), Alt. media (Ht - Desv St) por RODAL    ( '+
                    ROD + ' - ' + PAR + ' - ' + str(n1) +' arb )',fontsize=20,fontweight='bold')
        
        ax.set_xlabel('Id_Rodal-Spp',fontsize=20,fontweight='bold');
        
        ax.set_ylabel(' H_100, Ht (metros)',fontsize=20,fontweight='bold')

        plt.yticks(size=20,fontweight='bold',rotation=0)
        plt.xticks(size=z1,fontweight='bold',rotation=45, ha='right')
        plt.tick_params(axis='x', which='both', bottom=True, top=False, labelbottom=True)
    #     #-------------------------------------------------------------------------------
    #     # Define el tamaño de los ticks X de RODALES
    #     eje_x_rod_line(n_rod)
    #     customize_plot_ticks(35)
    #     #-------------------------------------------------------------------------------
        plt.tight_layout()
        plt.savefig(path3+'Graf6.pdf')
        plt.close()
        
    #---------------------------------------------------------------
    # (6a) - Indice de Sitio medio por ID-RODAL
    #---------------------------------------------------------------
        sns.set(style="whitegrid")
    #    plt.figure(figsize=(10,5))
        plt.figure(figsize=(20,10))
        
        ax = sns.lineplot(x=df1.Clave_Rodal, y=df1.ISitio , label='ISitio', ci='sd', color='red', linewidth = 2)
    
        if Ht_max1 > 50 : 
            valor_H = 70
        else:
            valor_H = 50
                
    #    ax.set(xlim=(0, n_rod))
        ax.set(ylim=(0, valor_H ))

        ax.set_title('(6a) - Indice de Sitio a la edad clave de la especie por RODAL    ( ' +
                    ROD + ' - ' + PAR + ' - ' + str(n1) +' arb )',fontsize=20,fontweight='bold')
        
        ax.set_xlabel('Id_Rodal-Spp',fontsize=20,fontweight='bold');
        ax.set_ylabel(' Indice Sitio (metros)',fontsize=20,fontweight='bold')

        plt.yticks(size=20,fontweight='bold',rotation=0)
        plt.xticks(size=z1,fontweight='bold',rotation=45, ha='right')
        plt.tick_params(axis='x', which='both', bottom=True, top=False, labelbottom=True)
    #     #-------------------------------------------------------------------------------
    #     # Define el tamaño de los ticks X de RODALES  
    #     eje_x_rod_line(n_rod) 
    #     customize_plot_ticks(35) # angulo tick
    #     #-------------------------------------------------------------------------------
        plt.tight_layout()
        plt.savefig(path3+'Graf6a.pdf')
        plt.close()

    #---------------------------------------------------------------
    # (7) - HPoda media por ID-RODAL
    #---------------------------------------------------------------
        sns.set(style="whitegrid")
    #    plt.figure(figsize=(10,5))
        plt.figure(figsize=(20,10))
        
        ax = sns.lineplot(x=df1.Clave_Rodal, y=df1.HPoda,label=ROD,ci='sd')

        ax.set_title('(7) - Altura Poda (m) media por RODAL - (Desv St)    ( ' +
                    ROD + ' - ' + PAR + ' - ' + str(n1) +' arb )',fontsize=20,fontweight='bold')
        ax.set_xlabel('Id_Rodal-Spp',fontsize=20,fontweight='bold');
        ax.set_ylabel('Altura Poda (cm)',fontsize=20,fontweight='bold')

        plt.yticks(size=20,fontweight='bold',rotation=0)
        plt.xticks(size=z1,fontweight='bold',rotation=45, ha='right')
        
        if HPoda_max1 > 10: ax.set(ylim=(0, 20)) ; ax.set_yticks([0,1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20])
        else:
            ax.set(ylim=(0, 10))            
            ax.set_yticks([0,1,2,3,4,5,6,7,8,9,10])
        
    #     #-------------------------------------------------------------------------------
    #     # Define el tamaño de los ticks X de RODALES   
    #     eje_x_rod_line(n_rod)
    #     customize_plot_ticks(35) # angulo tick
    #     #-------------------------------------------------------------------------------
        plt.tick_params(axis='x', which='both', bottom=True, top=False, labelbottom=True)
        plt.tight_layout()
        plt.savefig(path3+'Graf7.pdf')
        plt.close()

    #---------------------------------------------------------------
    # (8) - N° arboles y N° Varetas por hectarea por ID-RODAL
    #---------------------------------------------------------------
        sns.set(style="whitegrid")
    #    plt.figure(figsize=(10,5))
        plt.figure(figsize=(20,10))

        # Fact1: Densidad/ha
        ax = sns.lineplot(x=df1.Clave_Rodal, y=df1.Fact1 , label=' N°Arb/ha'  , color='red'   , ci='sd', linewidth = 5) 
        # Dens : Varas/ha  
        ax = sns.lineplot(x=df1.Clave_Rodal, y=df1.Dens  , label=' N°Varas/ha', color='black' , marker='o',
                        linestyle='dashed', linewidth = 3, ci=None)

    # linestyle='--': '-', '--', '-.', ':', 'None', ' ', '', 'solid', 'dashed', 'dashdot', 'dotted'
        
        if Dens_max1 <= 1000: ax.set_yticks([0,100,200,300,400,500,600,700,800,900,1000])
        elif Dens_max1 >  1000 & Dens_max1 <= 2000 : ax.set_yticks([0,200,400,600,800,1000,1200,1400,1600,1800,2000,2500,3000])
        elif Dens_max1 >  2000 : ax.set_yticks([0,500,1000,1500,2000,2500,3000])
            
        ax.set(ylim=(0, Dens_max1));
            
        ax.set_title('(8) - N°Arb/ha (Desv St) y N°Varetas/ha por RODAL    ( ' +
                    ROD + ' - ' + PAR + ' - ' + str(n1) +' arb )',fontsize=20,fontweight='bold')
        ax.set_xlabel('Id_Rodal-Spp',fontsize=20,fontweight='bold');
        ax.set_ylabel(Nz + ' arboles/ha',fontsize=20,fontweight='bold')


        plt.yticks(size=20,fontweight='bold',rotation=0)
        plt.xticks(size=z1,fontweight='bold',rotation=45,ha='right')
        plt.tick_params(axis='x', which='both', bottom=True, top=False, labelbottom=True)

    #     #-------------------------------------------------------------------------------
    #     # Define el tamaño de los ticks X de RODALES 
    #     eje_x_rod_line(n_rod)
    #     customize_plot_ticks(35) # angulo tick
    #     #-------------------------------------------------------------------------------
        plt.tight_layout()
        plt.savefig(path3+'Graf8.pdf')
        plt.close()

    #---------------------------------------------------------------
    # (8a) - % Presencia Spp por RODAL
    #---------------------------------------------------------------     
        t21['Presencia']= t21['N°Parc/Rodal-Spp']/t21['frec1']*100

        sns.set(style="whitegrid")
        plt.figure(figsize=(20,10))

    #    ax= sns.countplot(x=t21.Clave_Rodal,color='lawngreen',edgecolor='green')
        ax = sns.barplot(x=t21.Clave_Rodal, y=t21.Presencia , color='lightblue',edgecolor='black')
        
        ax.set_title('(8a)  -  % Presencia de cada Spp por Rodal   ( ' + 
                    ROD + ' - ' + PAR + ' - ' + str(n1) +' arb )',fontsize=25,fontweight='bold')

        plt.yticks(size=20,fontweight='bold',rotation=0)
        plt.xticks(size=z1,fontweight='bold',rotation=45, ha='right')
        plt.tick_params(axis='x', which='both', bottom=True, top=False, labelbottom=True)
        
        ax.set_xlabel('Clave_Rodal',fontsize=15,fontweight='bold');
        ax.set_ylabel('(%)  Presencia',fontsize=25,fontweight='bold')
        ax.set_ylim(0, 100)

        plt.tight_layout()  # Adjust layout to avoid overlap   
        plt.savefig(path3+'Graf8a.pdf')
        plt.close()  
        
    #---------------------------------------------------------------
    # (8b) - Tabla de distribucion diametrica de parcelas
    #---------------------------------------------------------------     
        sns.set(style="whitegrid")
        plt.figure(figsize=(20,10))
        
        df1['Clave_Rodal_F']=df1['Predio'].astype(str)+'-'+df1['Id-Predio'].astype(str)+'-'+  \
                        df1['Rodal'].astype(str)+'-'+df1['Apla'].astype(str)+'-'+  \
                        df1['Edad INV'].astype(str)
        
        df1['DAP1'] = (df1['DAP'] // 2) * 2 + 1
        
        df_f = df1.groupby(['Clave_Rodal_F','DAP1']).agg({'Dens':['mean']})
        df_f = df_f.droplevel(axis=1, level=1).reset_index()
        
        ax=sns.lineplot(data=df_f, x='DAP1', y='Dens', hue='Clave_Rodal_F', linewidth = 3, marker="o")
        
        ax.set_title('(8b) - Tabla de distribucion diametrica de parcelas por Rodal ( ' + 
                    ROD + ' - ' + PAR + ' - ' + str(n1) +' arb )',fontsize=22,fontweight='bold')
                    
        plt.yticks(size=20,fontweight='bold',rotation=0)
        plt.xticks(size=z1,fontweight='bold',rotation=45, ha='right')
        plt.tick_params(axis='x', which='both', bottom=True, top=False, labelbottom=True)
                    
        ax.set_xlabel('DAP',fontsize=20,fontweight='bold');
        ax.set_ylabel('N° Arboles/ha',fontsize=25,fontweight='bold')
        ax.set_ylim(0,Dens_max1)

        plt.tight_layout()  # Adjust layout to avoid overlap   
        plt.savefig(path3+'Graf8b.pdf')
        plt.close()  
            
    #---------------------------------------------------------------
    # (9) - Numero de parcelas por RODAL
    #---------------------------------------------------------------  
        sns.set(style="whitegrid")   
        plt.figure(figsize=(20,10))
        
    #   N°Parc/Rodal-Spp
        ax = sns.countplot(x=df1.Clave_Rodal,color='lawngreen',edgecolor='green')
        ax =  sns.lineplot(x=t21.Clave_Rodal, y=t21.frec1,label='N° Parcelas de cada Spp/Rodal'+\
                        '\n- Esta linea siempre coincide con cada barra verde cuando es una Spp.'+\
                        '\n- Cuando el inventario es multi-spp, las barras verdes indican cuantas parcelas de cada spp'+\
                        ' hay por rodal.',\
                        color='red',linewidth = 3) 
        
    #    ax = sns.lineplot(x=t1.Id_Rod, y=t1['count'],color='red')
        ax.set_title('(9) - ' + Nz + ' Parcelas por RODAL    ( ' +
                    ROD + ' - ' + PAR + ' - ' + str(n1) +' arb )',fontsize=25,fontweight='bold')

        ax.set_xlabel('Id_Rodal-Spp'  ,fontsize=20,fontweight='bold');
        ax.set_ylabel(Nz + ' Parcelas',fontsize=20,fontweight='bold')

    #    ax.set(xlim=(-0.5, n_rod));

        # t1_Rod_Max : N° max de parcelas para todos los rodales
        if t1_Rod_Max <= 10:
            plt.yticks(size=20,fontweight='bold',rotation=0)
            plt.xticks(size=z1 ,fontweight='bold',rotation=45, ha='right')
            y_ticks = np.arange(0, 11, 1)
            plt.yticks(y_ticks)        
        elif t1_Rod_Max >  10  and t1_Rod_Max <= 50 :
            plt.yticks(size=20,fontweight='bold',rotation=0)
            plt.xticks(size=z1 ,fontweight='bold',rotation=45, ha='right')
            y_ticks = np.arange(0, 51, 5)
            plt.yticks(y_ticks)
        elif t1_Rod_Max >  50  and t1_Rod_Max <=100 : 
            plt.yticks(size=20,fontweight='bold',rotation=0)
            plt.xticks(size=z1 ,fontweight='bold',rotation=45, ha='right')
            y_ticks = np.arange(0, 101, 10)
            plt.yticks(y_ticks)
        elif t1_Rod_Max > 100  and t1_Rod_Max <=200 : 
            plt.yticks(size=20,fontweight='bold',rotation=0)
            plt.xticks(size=z1 ,fontweight='bold',rotation=45, ha='right')
            y_ticks = np.arange(0, 201, 10)
            plt.yticks(y_ticks)
        elif t1_Rod_Max > 200 : 
            plt.yticks(size=20,fontweight='bold',rotation=0)
            plt.xticks(size=z1 ,fontweight='bold',rotation=45, ha='right')
            y_ticks = np.arange(0, t1_Rod_Max+1, 25)
            plt.yticks(y_ticks)
        
    #     #-------------------------------------------------------------------------------
    #     # Define el tamaño de los ticks X de RODALES  
    #     eje_x_rod_bar(n_rod)
    #     customize_plot_ticks(35) # angulo tick
    #     #-------------------------------------------------------------------------------
        plt.tick_params(axis='x', which='both', bottom=True, top=False, labelbottom=True)
        
        plt.tight_layout()
        plt.savefig(path3+'Graf9.pdf')
        plt.close()        
        
    #--------------------------------------------------------------------
    # (10) - Grafico de alturas medidas y numero de arboles por PARCELA
    #--------------------------------------------------------------------
        # Ordena por el id de parcela
        df1 = df1.fillna(0)
        
        df1 = df1.sort_values(['Id_Parc'],ascending = [True])

        sns.set(style="whitegrid")
        plt.figure(figsize=(20,10))
        
        df1['Id_Parc'] = df1['Id_Parc'].astype(int)

    #     ax = sns.lineplot(x=df1.Id_Parc, y=df1.n_HPoda  , label= Nz + ' arb podados medidos',color='blue',
    #                       linestyle='dotted',linewidth = 3)
        sns.barplot(x='Id_Parc', y='Narb_parc', data=df1, label= Nz + ' TOTAL arb medidos', color='lawngreen')
        ax = sns.lineplot(x=df1.Id_Parc-1, y=df1.n_HPoda, label= Nz + ' arb podados medidos',color='red',linewidth = 1)
        ax = sns.lineplot(x=df1.Id_Parc-1, y=df1.n_Ht   , label= Nz + ' alturas medidas',color='black',linewidth = 1)
        
        ax.set(ylim=(0, Narb_parc_max1));

        ax.set_title('(10) - '+Nz+' arboles y '+Nz+' de alturas medidas por PARCELA    ( '+
                    ROD + ' - ' + PAR + ' - ' + str(n1) +' arb )',fontsize=22,fontweight='bold')
        
        ax.set_xlabel('Id_Parcela-Spp',fontsize=20,fontweight='bold');
        ax.set_ylabel(Nz +' Arboles',fontsize=20,fontweight='bold')
        
        #---------------------------------------------------------
        # Define el tamaño y n° de los ticks X de las parcelas  
        #    eje_x_parc(n_parc_max)
        n_rod=n_parc_max
        eje_x_rod_line(n_rod)
        #---------------------------------------------------------
        
        # Set xticks every 25 units starting from 1
    #    ax.set_xticks([1, 25, 50, 75, 100,125])
        ax.set(xlim=(1, n_parc_max));
    
        #=============================================================    
    #    df1['Id_Parc'] = df1['Id_Parc'].astype(int)
    #    df1['Id_Parc'] = df1['Id_Parc'].astype(str)+'-'+'Spp'
        
    # Manually set x-ticks starting from 1 and increasing by 25
    #     ticks = range(1, max(df1['Id_Parc']) + 0, 10)
    # # # #     # Subtract 1 from max value to adjust tick placement
    #     ax.set_xticks([i if i == 1 else i - 1 for i in ticks])
    # # # # Set the corresponding labels
    #     ax.set_xticklabels([str(i) if i == 1 else str(i - 1) for i in ticks])
        
    #   Manually set x-ticks starting from 1 and increasing by 20
        ticks = range(1, max(df1['Id_Parc']) + 1, 20)
    #   Subtract 1 from max value to adjust tick placement
        ax.set_xticks([i if i == 0 else i - 2 for i in ticks])
    #   Set the corresponding labels
        ax.set_xticklabels([str(i) if i == 2 else str(i - 1) for i in ticks])

    #=============================================================  
        
        plt.yticks(size=20,fontweight='bold',rotation=0)
        plt.xticks(size=8,fontweight='bold',rotation=90)
        plt.tick_params(axis='x', which='both', bottom=True, top=False, labelbottom=True)
        
        plt.tight_layout()
        plt.savefig(path3+'Graf10.pdf')
        plt.close()

    #---------------------------------------------------------------
    # (11) - Grafico de superficie de muestreo por PARCELA
    #---------------------------------------------------------------
        df1['Id_Parc'] = df1['Id_Parc'].astype(int)
    #    df1['Id_Parc_1'] = df1['Id_Parc'].astype(str) + '-' + df1['Spp'].astype(str)
        
        sns.set(style="whitegrid")
        plt.figure(figsize=(20,10))

        ax = sns.lineplot(x=df1.Id_Parc, y=df1.Sup_Parc_m2_min, label=PAR, color='red', linewidth = 4)

        ax.set_title('(11) - Superficie de cada PARCELA (m2)    ( '+
                    ROD + ' - ' + PAR + ' - ' + str(n1) +' arb )',fontsize=25,fontweight='bold')
        ax.set_xlabel('Id_Parcela-Spp',fontsize=20,fontweight='bold');
        ax.set_ylabel('Superficie (m2)',fontsize=20,fontweight='bold')

        # DEF ----------------------------------------------------
        # Define el tamaño y n° de los ticks X de las parcelas  
    #    eje_x_parc(n_parc_max)
        n_rod=n_parc_max
        eje_x_rod_line(n_rod)
        #---------------------------------------------------------

    #    ax.set_yticks([0,200,400,600,800,1000,1200,1400,1600,1800,2000,2200,2400,2600])

        if Sup_max > 1000: ax.set(ylim=(0, 2000))
        else:
            ax.set(ylim=(0, 1000));

    #    plt.xticks(size=12,fontweight='light',rotation=90)
        plt.yticks(size=20,fontweight='bold',rotation=0)
        plt.tick_params(axis='x', which='both', bottom=True, top=False, labelbottom=True)  

        plt.tight_layout()
        plt.savefig(path3+'Graf11.pdf')
        plt.close()

    #---------------------------------------------------------------
    # (12) - Grafico del coeficiente de esbeltez por PARCELA
    #---------------------------------------------------------------
        df1['Co_esb']= df1['Ht_est']/df1['DAP'] # Grafica el Coef. de Esbeltez solo para las alturas reales ( Ht > 0 )
        
        sns.set(style="whitegrid")
        plt.figure(figsize=(20,10))

    #    ax = sns.lineplot(x=df1.Id_Parc, y=df1.Co_esb, label=PAR, color='red', linewidth = 2)
        ax = sns.lineplot(x=df1.Id_Parc, y=df1.Co_esb, label=PAR, color='red', linewidth=2, marker='.', 
                    markerfacecolor='red', markeredgecolor='black')

        ax.set_title('(12) - Coeficiente de Esbeltez - (Ht/DAP)    ( ' + 
                    ROD + ' - ' + PAR + ' - ' + str(n1) +' arb )',fontsize=25,fontweight='bold')
        ax.set_xlabel('Id_Parcela-Spp',fontsize=20,fontweight='bold');
        ax.set_ylabel('Coeficiente de Esbeltez',fontsize=20,fontweight='bold')
    
        # DEF ----------------------------------------------------
        # Define el tamaño y n° de los ticks X de las parcelas  
    #    eje_x_parc(n_parc_max)
        n_rod=n_parc_max
        eje_x_rod_line(n_rod)
        #---------------------------------------------------------
        
    #    plt.xticks(size=12,fontweight='light',rotation=90)
        plt.yticks(size=20,fontweight='bold',rotation=0)
        
        ax.set_yticks([0, 0.5, 1.0, 1.5, 2.0])
        #ax.set_ylim(100, 100, 500, 3200) # pone escalas 0, 100, 500, 3200
        
    #    ax.set(xlim=(0, n_parc_max));
        ax.set(ylim=(0, 2));
        plt.tick_params(axis='x', which='both', bottom=True, top=False, labelbottom=True)

        plt.tight_layout()
        plt.savefig(path3+'Graf12.pdf')
        plt.close()
        
    #---------------------------------------------------------------
    # (13) - Grafico Coeficiente de Variacion DAP (%) por PARCELA
    #---------------------------------------------------------------  
        sns.set(style="whitegrid")
        plt.figure(figsize=(20,10))

    #    ax = sns.lineplot(x=df1.Id_Parc, y=df1.CV1, label=PAR, color='red', linewidth = 2)
        ax = sns.lineplot(x=df1.Id_Parc, y=df1.CV1, label=PAR, color='red', linewidth=2, marker='.', 
                    markerfacecolor='red', markeredgecolor='black')

        ax.set_title('(13) - Coeficiente Variacion (%) del DAP    ( ' +
                    ROD + ' - ' + PAR + ' - ' + str(n1) +' arb )',fontsize=25,fontweight='bold')
        ax.set_xlabel('Id_Parcela-Spp',fontsize=20,fontweight='bold');
        ax.set_ylabel('Coef. Variacion (%)',fontsize=20,fontweight='bold')
    
        # DEF ----------------------------------------------------
        # Define el tamaño y n° de los ticks X de las parcelas  
    #    eje_x_parc(n_parc_max)
        n_rod=n_parc_max
        eje_x_rod_line(n_rod)
        # --------------------------------------------------------
        
    #    plt.xticks(size=12,fontweight='light',rotation=90)
        plt.yticks(size=20,fontweight='bold',rotation=0)
        
    #     ax.set(xlim=(0, n_parc_max));
    #     ax.set_yticks([0, 10, 20, 30, 40, 50, 60, 70, 80, 90, 100])
        ax.set(ylim=(0, 100));
        plt.tick_params(axis='x', which='both', bottom=True, top=False, labelbottom=True)
        
        plt.tight_layout()
        plt.savefig(path3+'Graf13.pdf')
        plt.close()

    #----------------------------------------------------------------------------------
    # (14) - Grafico Coeficiente de Variacion Coeficiente Esbeltez (%) por PARCELA
    #----------------------------------------------------------------------------------
        sns.set(style="whitegrid")
        plt.figure(figsize=(20,10))

        ax = sns.lineplot(x=df1.Id_Parc, y=df1.CV2, label=PAR, color='red', linewidth=2, marker='.', 
                    markerfacecolor='red', markeredgecolor='black')

        ax.set_title('(14) - Coef. Variacion (%) del Coef. Esbeltez - (Ht/DAP)    ( ' +
                    ROD + ' - ' + PAR + ' - ' + str(n1) +' arb )',fontsize=22,fontweight='bold')
        ax.set_xlabel('Id_Parcela-Spp',fontsize=20,fontweight='bold');
        ax.set_ylabel('Coef. Variacion (%)',fontsize=20,fontweight='bold')
        
    #    plt.xticks(size=12,fontweight='light',rotation=90)
        plt.yticks(size=20,fontweight='bold',rotation=0)
        
    #    ax.set(xlim=(0, n_parc_max));
        ax.set(ylim=(0, 100));

        # DEF ----------------------------------------------------
        # Define el tamaño y n° de los ticks X de las parcelas  
    #    eje_x_parc(n_parc_max)
        n_rod=n_parc_max
        eje_x_rod_line(n_rod)
    # --------------------------------------------------------
        plt.tick_params(axis='x', which='both', bottom=True, top=False, labelbottom=True)
        
        plt.tight_layout()
        plt.savefig(path3+'Graf14.pdf')
        plt.close()
        
    #---------------------------------------------------------------
    # (15) - VOLUMENES POR PARCELA (m3/ha)
    #---------------------------------------------------------------   
        sns.set(style="whitegrid")
        plt.figure(figsize=(20,10))
        
        df1['V_ha'] = pd.to_numeric(df1['V_ha'], errors='coerce')
        max_V = df1['V_ha'].max()
    #    df1.dropna(subset=['V_ha'], inplace=True)  # Remove rows where 'V_ha' is NaN
        
        ax = sns.lineplot(x=df1.Id_Parc, y=df1.V_ha, label=PAR, color='red', linewidth=2, marker='.', 
                    markerfacecolor='red', markeredgecolor='black')

        ax.set_title('(15) - Volumen por PARCELA (m2)    ( '+ 
                    ROD + ' - ' + PAR + ' - ' + str(n1) +' arb )',fontsize=25,fontweight='bold')
        ax.set_xlabel('Id_Parcela-Spp' ,fontsize=20,fontweight='bold');
        ax.set_ylabel('Volumen (m3/ha)',fontsize=20,fontweight='bold')

        # DEF ----------------------------------------------------
        # Define el tamaño y n° de los ticks X de las parcelas  
    #    eje_x_parc(n_parc_max)
        n_rod=n_parc_max
        eje_x_rod_line(n_rod)
        #---------------------------------------------------------
        
    #    ax.set_yticks([0,200,400,600,800,1000,1200,1400,1600,1800,2000,2200,2400,2600])

        
        # Convert the column to numeric, coercing errors to NaN
    #    df1['V_ha'] = pd.to_numeric(df1['V_ha'], errors='coerce')
    #    all_below_zero = df1['V_ha'].lt(0).all()
        
        # Check if all values in the DataFrame are less than 0
        all_below_zero = df1['V_ha'].lt(0).all().all()
        
        # Assign paso based on the result
        paso_vol = 1 if all_below_zero else 0
        
        if paso_vol==1:
            ax.set(ylim=(-100, 500))
            ax.annotate('** ERROR ** - Todas las formulas de volumen de la planilla "Modelos-Volumen.xlsx" tienen errores\n'
                                ' o no existe el Id_Volumen especificado en la columna DATA5 de la\n'
                                ' "Planilla de Inventario".',
                xy=(0.5, 0.5), xycoords='axes fraction',
                ha='center', va='center', fontsize=20, color='red')
        else:    
            if max_V > 1000                  : y_vol=1500 ; ax.set(ylim=(0, y_vol))
            if max_V > 500 and max_V <= 1000 : y_vol=1000 ; ax.set(ylim=(0, y_vol))
            if max_V >=  0 and max_V <=  500 : y_vol=500  ; ax.set(ylim=(0, y_vol))
            if (df1['V_ha'] < 0).any()       :              ax.set(ylim=(-100, max_V)) # True or False
            
        plt.yticks(size=20,fontweight='bold',rotation=0)

        plt.tick_params(axis='x', which='both', bottom=True, top=False, labelbottom=True)
        
        plt.tight_layout()
        plt.savefig(path3+'Graf15.pdf')
        plt.close()

    #---------------------------------------------------------------
    # (16) - VOLUMENES POR SPP Y RODAL (m3/ha) - STACKED BAR
    #---------------------------------------------------------------   
        from matplotlib.font_manager import FontProperties

        t210.set_index('Clave', inplace=True)

        # Plot the stacked bar chart
        fig, ax = plt.subplots(figsize=(20, 10))  # Adjust figure size to make room for the legend
        
        t210.plot(kind='bar', stacked=True, ax=ax, linewidth=0)
        
        ax.set_title('(16) - Volumen (m3/ha) por Especie y Clave Rodal    ( '+ 
                    ROD + ' - ' + PAR + ' - ' + str(n1) +' arb )',fontsize=25,fontweight='bold')
        ax.set_xlabel('Clave Rodal',fontsize=15,fontweight='bold');
        ax.set_ylabel('Volumen (m3/ha)',fontsize=24,fontweight='bold')

        ax.tick_params(axis='x', labelsize=8)  # Adjust the font size of x-axis labels
        for label in ax.get_xticklabels():
            label.set_fontweight('bold')       # Set the font weight to bold

        ax.tick_params(axis='y', labelsize=12) # Adjust the font size of x-axis labels
        for label in ax.get_yticklabels():
            label.set_fontweight('bold')       # Set the font weight to bold

        ax.set_xticklabels(ax.get_xticklabels(), rotation=30, ha='right')

        # Set the y-axis limit
        if paso_vol == 1:
            ax.set(ylim=(-100, 500))
            ax.annotate('** ERROR ** - Todas las formulas de volumen de la planilla "Modelos-Volumen.xlsx" tienen errores\n'
                                ' o no existe el Id_Volumen especificado en la columna DATA5 de la\n'
                                ' "Planilla de Inventario".',
                xy=(0.5, 0.5), xycoords='axes fraction',
                ha='center', va='center', fontsize=20, color='red')     
        else:
            if max_V > 1000                  : y_vol=1500 ; ax.set(ylim=(0, y_vol))
            if max_V > 500 and max_V <= 1000 : y_vol=1000 ; ax.set(ylim=(0, y_vol))
            if max_V >=  0 and max_V <=  500 : y_vol=500  ; ax.set(ylim=(0, y_vol))
            if (df1['V_ha'] < 0).any()       :              ax.set(ylim=(-100, max_V)) # True or False
        
        # Move the legend outside the plot area
        ax.legend(title='Especies', fontsize=12, bbox_to_anchor=(1, 1), loc='upper left')

        # Customize the y-axis grid lines
        ax.yaxis.grid(True, which='both', linestyle='--', linewidth=0.3)  # Enable grid lines and style them
        ax.yaxis.set_major_locator(plt.MultipleLocator(100))  # Set grid lines every 100 units

        # Adjust subplot parameters if needed
        plt.subplots_adjust(left=0.05, right=0.90, top=0.9, bottom=0.3)  # Adjust margins
        
        #Add a comment to the bottom right of the plot
        #The y value is set to a negative value to place the text below the x-axis
        if n_spp > 1:
            ax.text(1.01, 0.1, 'Los valores de volumen\n estan ordenados\n alfabeticamente por Spp\n segun la tabla de colores.',
                    ha='left', va='top', fontsize=11, color='red',
                    transform=ax.transAxes, bbox=dict(facecolor='lightgrey', alpha=0.5))

    #     # Show the plot
    #     plt.show()
        plt.tight_layout()
        plt.savefig(path3+'Graf16.pdf')
        plt.close()

    #---------------------------------------------------------------
    # FIN GRAFICOS
    #---------------------------------------------------------------

        g1 =path3+'Graf1.pdf'
        g2 =path3+'Graf2.pdf'
        g3 =path3+'Graf3.pdf'
        g4 =path3+'Graf4.pdf'
        g5 =path3+'Graf5.pdf'
        g5a=path3+'Graf5a.pdf'
        g6 =path3+'Graf6.pdf'
        g6a=path3+'Graf6a.pdf'
        g7 =path3+'Graf7.pdf'
        g8 =path3+'Graf8.pdf'
        g8a=path3+'Graf8a.pdf'
        g8b=path3+'Graf8b.pdf'
        g9 =path3+'Graf9.pdf'
        g10=path3+'Graf10.pdf'
        g11=path3+'Graf11.pdf'
        g12=path3+'Graf12.pdf'
        g13=path3+'Graf13.pdf'
        g14=path3+'Graf14.pdf'
        g15=path3+'Graf15.pdf'
        g16=path3+'Graf16.pdf'

        pdfs = [g1,g2,g3,g4,g5,g5a,g6,g6a,g7,g8,g8a,g8b,g9,g10,g11,g12,g13,g14,g15,g16]
        merger = PdfMerger()

        for pdf in pdfs:
            merger.append(pdf)

        merger.write(path3+'(7)-Graficos_Estadigrafos_______( ' + newdir + '.pdf')
        merger.close()
        
    #    plt.close('all')
        os.remove(g1)
        os.remove(g2)
        os.remove(g3)
        os.remove(g4)
        os.remove(g5)
        os.remove(g5a)
        os.remove(g6)
        os.remove(g6a)
        os.remove(g7)
        os.remove(g8)
        os.remove(g8a)
        os.remove(g8b)
        os.remove(g9)
        os.remove(g10)
        os.remove(g11)
        os.remove(g12)
        os.remove(g13)
        os.remove(g14)
        os.remove(g15)
        os.remove(g16)
        
    #    plt.close('all')
        
    ahora = datetime.now()
    t_proc6 = ahora.strftime("%d-%m-%y %H:%M:%S")
    t_proc6= '5/5 Calyper_Graficos       : ' + t_proc6

    # OK-HISTOGRAMA de DAP por RODAL
    #plt.figure(figsize=(5,5));
    #zg = sns.FacetGrid(df1, col="Id_Rod",col_wrap=3, height=5);
    #zg = g.map(plt.hist, "DAP")
    #zg.set(xlim=(0, 80));
    #g.set(ylim=(0, 10));
    #g.set_title('HISTOGRAMA de DAP por RODAL')
    #z = g.map(plt.hist, "DAP");
    #zplt.savefig(path3+'Grafico12_Histograma_DAP_Rodales_seaborn.pdf')

    # OK-HISTOGRAMA de Ht por RODAL
    #df1 = df1[df1.Ht>0].copy()  # Ht > 0
    #g = sns.FacetGrid(df1, col="Clave_Rodal",col_wrap=4, height=5)
    #g = g.map(plt.hist, "Ht")
    #g.set(xlim=(0, 80));
    #g.set_title('HISTOGRAMA de Altura (m) por RODAL')
    #plt.savefig(path3+'Grafico13_Histograma_Ht_Rodales_seaborn.pdf')

    # # MATPLOTLIB - Graficos Idem pero con MATPLOTLIB
    # # OK-Grafica X-Y con puntos
    # plt.figure(figsize=(8, 5))

    # # Es necesario ordenar la variable X para el graficos de linea
    # df1= df1.sort_values(['DAP','Ht'],ascending = [True,True])

    # # Grafico de scatter
    # #plt.scatter(df1.DAP,df1.Ht, marker='*',color='red')

    # # Grafico de Linea
    # plt.plot(df1.DAP,df1.Ht,color='red')

    # plt.xlabel('DAP (cm)'  , fontsize=15, color='k',fontweight='bold')
    # plt.ylabel("Altura (m)", fontsize=15, color='k',fontweight='light')

    # plt.axis([0, 80, 0, 70])
    # plt.suptitle('Categorical Plotting',fontweight='bold')
    # plt.title('A simple line',fontweight='bold')
    # plt.grid(True)

    # plt.xticks(rotation=0,horizontalalignment='center',fontweight='bold',fontsize='large',);
    # plt.yticks(rotation=0,horizontalalignment='center',fontweight='bold',fontsize='medium',);

    # #plt.show()
    # plt.savefig(path3+'Grafico14_Histograma_test.pdf')


    # In[ ]:


    # FIN GRAFICOS


    # In[ ]:


    ##########################################################################################################
    # FIN SECUENCIA DE PROGRAMAS V
    ##########################################################################################################


    # In[ ]:





    # In[ ]:


    # Borra archivos innecesarios
    os.remove(path3 + '(5)-Parcelas_Estadigrafos.csv')
    #os.remove(path3 + '(8)-Parcelas_Output.csv')
    #os.remove(path3 + file20)  # Borra el archivo original de parcelas en formato csv: '(8)-Parcelas_Output.csv'

    if fortran=='si':
        # Genera archivo para ejecutar o no el trozador
        archi11=open(path3+'Status_Trozador.txt',"w")
        archi11.write('STATUS_PROCESO:,   OK')  
        archi11.close() 
        
    # Corre trozador en archivo Fortran
    #====================================================================================================
    if zprog == 1: # Corre programa Fortran
            import subprocess
            print('Ejecucion del Trozador')
            subprocess.call(['C:\Caliper\Exe1\\Trozador_V51.exe'])
        
    #        import shutil
            shutil.copy( path3 + 'Coeficientes.txt'    , 'C:/Caliper/temp/' )
            shutil.copy( path3 + 'Esquema_Trozado.txt' , 'C:/Caliper/temp/' )
            shutil.copy( path3 + 'Parcelas_Output.txt' , 'C:/Caliper/temp/' )
            shutil.copy( path3 + 'Status_Trozador.txt' , 'C:/Caliper/temp/' )


    #====================================================================================================
    #     # SE NECESITA LO SIGUIENTE:

    #     # Ejecutable del Trozador (puede estar en cualquier parte del disco)
    #     # ------> Trozador_V51.exe

    #     # Directorio con los archivos de entrada:
    #     # ------> C:\caliper\temp

    #     # Archivos de Entrada:
    #     # ------> 1.- Coeficientes.txt            (coeficientes modelo de regresion)
    #     # ------> 2.- Esquema_Trozado.txt         (esquema de trozado)
    #     # ------> 3.- Parcelas_Output.txt         (Archivo input de parcelas validado con las alturas estimadas)
    #     # ------> 4.- Status_Trozador.txt         (Marca que indica si el trozador puede ser corrido o no)

    #     # Archivo de Salida:
    #     # ------> Trozas_Arboles.csv   (Tiene el archivo con los datos de volumen generados por el trozador)

    #     # Run exe con el trozador
                    
    #     # Copia el archivo se salida que proceso el trozador desde:
    #     # (Origen)  ------> Directorio de salida Fortran
    #     # (Destino) ------> Directorio de Reportes de Calyper

    #     #shutil.copy('C:/Caliper/temp/Trozas_Arboles.csv','C:/Calyper/Calyper_Reportes/')
    #     shutil.copy('C:/Caliper/temp/Trozas_Arboles.csv',path3)


    # In[ ]:


    ahora = datetime.now()
    t_proc_fin = ahora.strftime("%d-%m-%y %H:%M:%S")

    ahora1 = datetime.now()
    seg  = ahora1-ahora0
    seg1 = seg.seconds
    min1 = seg1/60
    min2 = int(min1) 
    seg2 = min1-min2
    seg3 = round(seg2*60+0.5)
    print('\n' + '       Tiempo Proceso CPU (No considera tiempo de carguio del programa) : ',min2,"min ",seg3,'seg')
    print('\n' + '       Espere unos segundos.....................................')

    #archi0.close()
    #archi1.close()
    #archi0=open(archivo_p + ".txt","a")


    # In[ ]:





    # In[ ]:


    f1 = archivo_v + ".txt"                # Lee txt con archivo de Errores
    f2 = open(path3 + 'fproc.txt'  , 'w' ) # Genera txt con tiempos de proceso


    # In[ ]:


    f2.write(' ********************************' + '\n')
    f2.write('  TIEMPO PROCESO : ' + str(min2)   + " min " + str(seg3) + ' seg' +'\n') 
    f2.write(' ********************************' + '\n')
    f2.write('  Inicio : ' + t_ini + '\n')
    f2.write('  Fin    : ' + t_proc_fin + '\n') 
    f2.write(' ********************************' + '\n' + '\n')
    f2.close()
    f2 = path3 + 'fproc.txt'


    # In[ ]:


    zz=open(path3+ "(1)-REPORTE_ERRORES----------( "+ bb0 + '.txt' , 'w' ) # Crea archivo del Reporte de Errores
    # Este archivo reemplaza al archivo "(1)-REPORTE_VALIDACION" definido originalmente


    # In[ ]:


    filenames = [ f1, f2 ]
    for fname in filenames:   # Combina el txt con el Reporte de Errores y el txt con los tiempos de proceso.
        with open(fname) as infile:
            zz.write(infile.read())


    # In[ ]:


    zz.close()

    os.remove(archivo_v1+'.txt')
    os.remove(path3 + 'fproc.txt')

    os.remove(path1 + arch_parcelas1) # Borra copia del archivo de entrada que se genera desde el menu

    df_calyper.to_excel(path3 + file_caliper ,'Inventario', index=False, header=True)
    # Remove timestamp numbers from filename using regex
    
    clean_name = re.sub(r'_\d{14}_\d{6}', '', bb0)
    os.rename( path3 + file_caliper , path3 + '( '+ clean_name + '_TROZADOR' + '.xlsx')

    #directory_to_zip = path2

    ##########################################################################################
    # RENOMBRAR ARCHIVOS para sacar el nombre del directorio del inventario
    ##########################################################################################
    output_filename_ren = path3
    print("Iniciando proceso de renombrado en ruta:", output_filename_ren)
    
    for filename in os.listdir(output_filename_ren):
        try:
            print(f"\nProcesando archivo: {filename}")
            # Patrones de nombres de archivo y sus nuevos nombres
            patterns = {
                r'\(0\)-PARAMETROS_del_proceso.*?\.txt': '(0)-PARAMETROS_del_proceso.txt',
                r'\(1\)-REPORTE_ERRORES.*?\.txt': '(1)-REPORTE_ERRORES.txt',
                r'\(2\)-Validacion_Calidades_Ok.*?\.xlsx': '(2)-Validacion_Calidades_Ok.xlsx',
                r'\(3\)-Validacion_Rangos.*?\.xlsx': '(3)-Validacion_Rangos.xlsx',
                r'\(4\)-Coefs_Modelos_Altura.*?\.xlsx': '(4)-Coefs_Modelos_Altura.xlsx',
                r'\(5\)-Parcelas_Estadigrafos.*?\.xlsx': '(5)-Parcelas_Estadigrafos.xlsx',
                r'\(6\)-Graficos_Regresiones.*?\.pdf': '(6)-Graficos_Regresiones.pdf',
                r'\(7\)-Graficos_Estadigrafos.*?\.pdf': '(7)-Graficos_Estadigrafos.pdf',
                r'\(8\)-Graficos_Parcelas_DAP-H.*?\.pdf': '(8)-Graficos_Parcelas_DAP-H.pdf',
                r'\(9\)-Volumenes-Check.*?\.xlsx': '(9)-Volumenes-Check.xlsx'
            }


            print("Patrones cargados correctamente")

                
            # Verifica cada patrón contra el nombre del archivo
            for pattern, new_name in patterns.items():
                print(f"Verificando patrón: {pattern}")
                
                
                if re.match(pattern, filename):
                    print(f"Coincidencia encontrada con patrón: {pattern}")
                    old_path = os.path.join(output_filename_ren, filename)
                    new_path = os.path.join(output_filename_ren, new_name)
                    print(f"Rutas generadas - Vieja: {old_path}, Nueva: {new_path}")
                    
                    # Solo procede si existe el archivo original
                    if os.path.exists(old_path):
                        print(f"Archivo original existe en: {old_path}")
                        # Elimina archivo destino si ya existe
                        if os.path.exists(new_path):
                            print(f"Eliminando archivo destino existente: {new_path}")
                            os.remove(new_path)
                        
                        # Renombra el archivo
                        os.rename(old_path, new_path)
                        print(f"Archivo renombrado exitosamente: {filename} -> {new_name}")
                    break
            print("Proceso de verificación de patrones completado")
                    
        except Exception as e:
            print(f"ERROR al procesar el archivo {filename}")
            print(f"Tipo de error: {type(e).__name__}")
            print(f"Descripción del error: {str(e)}")
    
    print("Proceso de renombrado finalizado")

    directory_to_zip = path3
    output_filename = path3
    output_filename2 = path5

    # Get base directory name without date/time prefixes and suffixes
    print("Obteniendo nombre base del directorio...")
    base_dir = os.path.basename(directory_to_zip.rstrip('/'))
    print(f"Nombre base del directorio: {base_dir}")

    print("Limpiando nombre del directorio de prefijos y sufijos...")
    base_name = re.sub(r'(.+?)_\d{14}_\d{6}$', r'\1', base_dir) 
    print(f"Nombre limpio del directorio: {base_name}")

    # Create zip file with cleaned name
    print("Creando nombre del archivo ZIP...")
    zip_name = base_name + '.zip'
    print(f"Nombre del archivo ZIP: {zip_name}")

    print("Creando archivo ZIP...")
    shutil.make_archive(output_filename.rstrip('/'), 'zip', directory_to_zip)
    print(f"Archivo ZIP creado exitosamente en: {output_filename.rstrip('/')}.zip")
    
    # Handle duplicate files in destination
    dest_zip = os.path.join(os.path.dirname(output_filename2.rstrip('/')), zip_name)
    counter = 1
    print(f"Verificando archivo destino: {dest_zip}")
    while os.path.exists(dest_zip):
        print(f"Archivo destino ya existe, intentando con contador {counter}")
        name, ext = os.path.splitext(zip_name)
        dest_zip = os.path.join(os.path.dirname(output_filename2.rstrip('/')), f"{name}({counter}){ext}")
        counter += 1

    # Copy to destination with new name
    print(f"Copiando archivo ZIP a destino final: {dest_zip}")
    shutil.copy(output_filename.rstrip('/') + '.zip', dest_zip)
    print("Archivo ZIP copiado exitosamente")
    os.remove(temp_dir + '.zip')
    shutil.rmtree(temp_dir)
    print(f"Eliminando archivo temporal: {temp_dir}.zip")
    
    #print(f"Created zip file at {output_filename}.zip")


    # BORRA ARCHIVOS DE ENTRADA AL TROZADOR - dd10
    # if fortran == 'no' :
    #     os.remove(path3 + 'Coeficientes.txt' )
    #     os.remove(path3 + 'Esquema_Trozado.txt' )
    #     os.remove(path3 + 'Parcelas_Output.txt' )
    #     #os.remove(path3 + 'Status_Trozador.txt' )

    # sys.exit('\n' + '\n' + '******************************************' + '\n'
    #                      + '*--------- PROCESO TERMINADO OK ---------*' + '\n' 
    #                      + '*************************************************************************************' + '\n'
    #                      + ' REVISE LOS RESULTADOS EN EL DIRECTORIO --> "/Openfields/Calyper_Valida/Reportes"'  + '\n'
    #                      + '*************************************************************************************') 

    print('\n' + '\n' + '******************************************' + '\n'
                        + '*--------- PROCESO TERMINADO OK ---------*' + '\n' 
                        + '*************************************************************************************' + '\n'
                        + ' REVISE LOS RESULTADOS EN EL DIRECTORIO : /Openfields/Calyper_Valida/Reportes'       + '\n'
                        + '*************************************************************************************')

    if warning_rod != '':
        print('\n' + '** ADVERTENCIA ** - EL INVENTARIO PROCESADO TIENE MAS DE 1.000 RODALES')
        print('(Si va a ocupar el modulo de trozado de volumen debe dividir a menos de 1.000 rodales el archivo de parcelas)')


    # In[ ]:









