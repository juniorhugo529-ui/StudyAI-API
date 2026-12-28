# StudyAI — servidor de pruebas
1. Crear un repositorio privado en GitHub.
2. Subir el contenido de esta carpeta, conservando api/ y Dockerfile en la raíz.
3. Render: New > Web Service > conectar el repositorio, Runtime Docker, plan Free.
4. Configurar dos variables de entorno: GEMINI_API_KEY (la clave de Google AI Studio) y STUDYAI_TOKEN (contraseña aleatoria propia, al menos 24 caracteres alfanuméricos, distinta de Gemini). No incluirlas en GitHub.
5. Crear el servicio. Cuando esté Live, copiar su URL HTTPS.
6. Abrir URL/api/generar_examen.php. Debe devolver JSON con estado ok.
7. Abrir URL/api/probar_examen.php. Probar 5 preguntas con el token y texto manual, después PDF o foto. No usar datos confidenciales.
8. En Android Studio, cambiar SERVER_URL en MainActivity.kt por URL/api/generar_examen.php, y ejecutar.
El modo Free puede tardar en arrancar; cuotas Gemini y Render aplicables. Autenticación con token compartido solo para pruebas privadas, no para distribución pública. Revisar resultados de la IA. No almacenar claves en APK.
