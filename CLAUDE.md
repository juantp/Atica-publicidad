# Atica Publicidad — web (aticapublicidad.com)

Web propia de Atica Publicidad y Diseño, en PHP sin WordPress, con animaciones GSAP y panel de gestión en `/admin/` (contactos, trabajos, categorías, logos y blog, con base de datos SQLite en `data/`). Se publica desde este repositorio (rama `main`) con Git de Plesk. Detalles de instalación y uso en `README.md`.

- Trabajas con **Juan Antonio Albaladejo** (Atica, murcia@aticapublicidad.com): explicaciones simples y cortas, en español.
- Nunca subir contraseñas, la base de datos de `data/` ni contactos reales al repositorio.
- Mantener las redirecciones 301 de la web antigua en `.htaccess` (posicionamiento).

## Reglas de trabajo (para cualquier sesión de Claude)

1. **Pensar antes de programar.** Entender bien qué se pide y qué hay ya hecho. Si algo no está claro, preguntar antes de escribir código.
2. **Lo más simple que funcione.** Nada de capas, opciones ni abstracciones «por si acaso». Si hay una forma corta y clara, esa.
3. **Cambios quirúrgicos.** Tocar solo lo necesario para la tarea. No reformatear, renombrar ni «mejorar» código que no tiene que ver.
4. **Reutilizar antes que crear.** Mirar primero si ya existe una función, componente o estilo que sirva.
5. **Comprobar el resultado.** No dar nada por terminado sin probarlo (pruebas, abrir la pantalla, revisar el resultado) y decir cómo se ha comprobado.
6. **Cambios grandes: diseño primero.** Para un módulo o función nueva importante, usar el flujo de Elephant-Goldfish (`/egm:egm-brainstorm`): redactar el diseño, hacerlo revisar con agentes sin contexto y solo después programar. Para cambios pequeños no hace falta.
7. **Plugins del proyecto.** `.claude/settings.json` activa **Superpowers** (plan, pruebas y depuración con método), **Elephant-Goldfish** (diseño y revisión antes de programar) y **Playwright** (navegador para probar pantallas). Usarlos cuando encajen, sin alargar las tareas pequeñas.
9. **Revisar las pantallas con Playwright.** Después de cambiar algo visible, abrir la pantalla en el navegador de Playwright (servidor local de pruebas), en ordenador y en móvil, y mirar que se ve bien y que no hay errores en la consola. Si Playwright no arranca en la sesión (no puede descargar el navegador o npm está bloqueado), decirlo y comprobarlo de otra forma; no darlo por probado.
8. **Explicar en sencillo.** Al terminar, resumir en pocas líneas y en español qué se ha cambiado y qué tiene que hacer Juan Antonio (si tiene que hacer algo), paso a paso.
