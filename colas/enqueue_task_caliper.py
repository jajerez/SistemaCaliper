 # enqueue_task.py

from Calyper_Valida_v4_cola import write_report
import sys

if __name__ == '__main__':
    numero_proceso = sys.argv[1] if len(sys.argv) > 1 else 'default'
    minutos = sys.argv[2] if len(sys.argv) > 2 else None
    nombreArchivo = sys.argv[3] if len(sys.argv) > 3 else None
    task = write_report.delay(numero_proceso, minutos, nombreArchivo)
    print(f'Tarea encolada: {task.id}')
    print(f'Tarea numero_proceso: {numero_proceso}')
    print(f'Tarea minutos: {minutos}')  
    print(f'Tarea nombreArchivo: {nombreArchivo}')  