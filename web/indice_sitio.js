let chartInstance = null;
let chartInstance2 = null;

        function insertarOperacion(operacion) {
            const textarea = document.getElementById("modeloEditable");
            const startPos = textarea.selectionStart;
            const endPos = textarea.selectionEnd;
            const beforeValue = textarea.value.substring(0, startPos);
            const afterValue = textarea.value.substring(endPos, textarea.value.length);
            textarea.value = beforeValue + operacion + afterValue;
            textarea.selectionStart = textarea.selectionEnd = startPos + operacion.length;
            textarea.focus();
        }

        function validarYFormatearModelo() {
            const modelo = document.getElementById("modeloEditable").value;
            generarModeloConAltura();
            try {
                // Compilar el modelo usando Math.js
                const expr = math.compile(modelo.replace(/ln/g, 'log'));

                // Definir valores de prueba para H y Edad
                const altura = parseFloat(document.getElementById("altura").value);
                const edad = parseFloat(document.getElementById("edad").value);
				const edadclave = parseFloat(document.getElementById("eclave").value);
                const scope = {
                    H: altura, // Altura ingresada
                    Edad: edad ,// Edad ingresada
					Ec: edadclave // Edad ingresada
                };

                // Evaluar la expresión con los valores ingresados
                const resultado = expr.evaluate(scope);

                // Verificar si el resultado es un número válido
                if (isNaN(resultado)) {
                    throw new Error("Resultado no es un número");
                }

                document.getElementById("resultadoValidacion").innerHTML = `<div class="alert alert-success">Modelo válido: IS = ${resultado} m</div>`;
                document.getElementById("indiceSitio").value = resultado;

                // Formatear y mostrar el modelo en LaTeX
                const latexModelo = modelo
                    .replace(/\*/g, '\\cdot ')
                    .replace(/ln/g, '\\ln')  // Reemplaza 'ln' por '\ln'
                    .replace(/\//g, '\\div ')
                    .replace(/\(/g, '\\left( ')
                    .replace(/\)/g, '\\right) ')
                    .replace(/\^/g, '^')
                    .replace(/exp\(([^)]+)\)/g, 'e^{$1}')
                    .replace(/(\d+\.\d+)/g, '{$1}');

                document.getElementById("formattedFunction").innerHTML = `$$S=${latexModelo}$$`;
                MathJax.typeset();

                // Graficar el modelo
                if (chartInstance) {
                    chartInstance.destroy();
                }

                const ctx = document.getElementById('chartContainer').getContext('2d');
                const alturas = [12, 14, 16, 18, 20, 25, 30, 35, 40, 45];
                
                // Generar datos para la gráfica
                const datasets = alturas.map((altura, index) => {
                    const edades = [];
                    const indicesSitio = [];
                    for (let i = 1; i <= 80; i++) {
                        scope.H = altura;
                        scope.Edad = i;
                        indicesSitio.push(expr.evaluate(scope));
                        edades.push(i);
                    }
                    return {
                        label: `Altura ${altura}m `,
                        data: indicesSitio,
                        fill: false,
                        borderColor: `hsl(${index * 50}, 100%, 50%)`
                    };
                });

                chartInstance = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: Array.from({length: 60}, (_, i) => i + 1),
                        datasets: datasets
                    },
                    options: {
                        plugins: {
                            title: {
                                display: true,
                                text: 'Curvas de Índice de Sitio(S) según Altura Dominante(H).'
                            }
                        },
                        scales: {
                            x: {
                                type: 'linear',
                                title: {
                                    display: true,
                                    text: 'Edad (años)'
                                }
                            },
                            y: {
                                type: 'linear',
                                title: {
                                    display: true,
                                    text: 'Índice de Sitio  (metros)'
                                }
                            }
                        }
                    }
                });
                // solo envia en caso de estar bueno el modelo 
                if (!isNaN(resultado)) {
                    enviarModelo(modelo, altura, edad, edadclave);
                }


            } catch (error) {
                document.getElementById("resultadoValidacion").innerHTML = `<div class="alert alert-danger">Modelo no válido: ${error.message}</div>`;
            }
        }

        function generarModeloConAltura() {
            const modelo = document.getElementById("modeloaltura").value;
            try {
                // Compilar el modelo usando Math.js
                const expr = math.compile(modelo.replace(/ln/g, 'log'));

                // Definir valores de prueba para H y Edad
                const altura = parseFloat(document.getElementById("altura").value);
                const edad = parseFloat(document.getElementById("edad").value);
				const edadclave = parseFloat(document.getElementById("eclave").value);
                const scope = {
                    S: altura, // Altura ingresada
                    Edad: edad ,// Edad ingresada
					Ec: edadclave // Edad ingresada
                };

                // Evaluar la expresión con los valores ingresados
                const resultado = expr.evaluate(scope);

                // Verificar si el resultado es un número válido
                if (isNaN(resultado)) {
                    throw new Error("Resultado no es un número");
                }

               

                // Formatear y mostrar el modelo en LaTeX
                const latexModelo = modelo
                    .replace(/\*/g, '\\cdot ')
                    .replace(/\//g, '\\div ')
                    .replace(/\(/g, '\\left( ')
                    .replace(/\)/g, '\\right) ')
                    .replace(/\^/g, '^')
                    .replace(/ln/g, '\\ln')  // Reemplaza 'ln' por '\ln'
                    .replace(/exp\(([^)]+)\)/g, 'e^{$1}')
                    .replace(/(\d+\.\d+)/g, '{$1}');

                document.getElementById("formattedFunctionAltura").innerHTML = `$$H=${latexModelo}$$`;
                MathJax.typeset();

                // Graficar el modelo
                if (chartInstance2) {
                    chartInstance2.destroy();
                }

                const ctx2 = document.getElementById('chartContainerAltura').getContext('2d');
                const alturas = [12, 14, 16, 18, 20, 22, 25, 30, 35, 40, 45];
                
                // Generar datos para la gráfica
                const datasets = alturas.map((altura, index) => {
                    const edades = [];
                    const indicesSitio = [];
                    for (let i = 1; i <= 80; i++) {
                        scope.S = altura;
                        scope.Edad = i;
                        indicesSitio.push(expr.evaluate(scope));
                        edades.push(i);
                    }
                    return {
                        label: `IS ${altura}m `,
                        data: indicesSitio,
                        fill: false,
                        borderColor: `hsl(${index * 50}, 100%, 50%)`
                    };
                });

                chartInstance2 = new Chart(ctx2, {
                    type: 'line',
                    data: {
                        labels: Array.from({length: 60}, (_, i) => i + 1),
                        datasets: datasets
                    },
                    options: {
                        plugins: {
                            title: {
                                display: true,
                                text: 'Curvas de Altura Dominante(H) según Índice de Sitio(S)'
                            }
                        },
                        scales: {
                            x: {
                                type: 'linear',
                                title: {
                                    display: true,
                                    text: 'Edad (años)'
                                }
                            },
                            y: {
                                type: 'linear',
                                title: {
                                    display: true,
                                    text: 'Altura (metros)'
                                }
                            }
                        }
                    }
                });
                
            } catch (error) {
                document.getElementById("resultadoValidacion").innerHTML = `<div class="alert alert-danger">Modelo no válido: ${error.message}</div>`;
            }
            

        }

        function enviarModelo(modelo, altura, edad, edadclave) {
            const xhr = new XMLHttpRequest();
            xhr.open("POST", "dao/indice_sitio_dao.php", true);
            xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
            xhr.onreadystatechange = function() {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    console.log(xhr.responseText);
                    //alert("Modelo guardado exitosamente en la base de datos.");
                }
            };
            xhr.send("modelo=" + encodeURIComponent(modelo) + "&altura=" + altura + "&edad=" + edad + "&edadclave=" + edadclave);
        }