<?php
// Textos legales (formato: ## título, **negrita**, - lista). Revisa con tu asesor antes de publicar.
$TITULAR = 'ATICA PUBLICIDAD Y DISEÑO';
$CIF = 'B73177990';
$DOM = 'C/ Vereda de Orihuela, 33 — 30700 Torre Pacheco (Murcia)';
$MAIL = EMAIL;
$WEB = 'aticapublicidad.com';
return [
'/aviso-legal/' => ['Aviso legal', <<<MD
## Datos identificativos
En cumplimiento de la Ley 34/2002, de Servicios de la Sociedad de la Información y de Comercio Electrónico (LSSI-CE), se informa de los datos del titular de este sitio web:

- **Titular:** $TITULAR
- **CIF:** $CIF
- **Domicilio:** $DOM
- **Email:** $MAIL
- **Teléfono:** {$GLOBALS['__phone']}

## Objeto y condiciones de uso
Este sitio web tiene como finalidad informar sobre los servicios de $TITULAR. El acceso y uso del sitio atribuye la condición de usuario e implica la aceptación de estas condiciones. El usuario se compromete a hacer un uso adecuado de los contenidos y a no emplearlos para actividades ilícitas o contrarias a la buena fe.

## Propiedad intelectual e industrial
Los contenidos de este sitio web (textos, diseño, imágenes, logotipos, código y demás elementos) son propiedad de $TITULAR o de terceros que han autorizado su uso. Queda prohibida su reproducción, distribución o transformación sin autorización expresa. Las imágenes de proyectos se muestran con fines de portfolio y pertenecen a sus respectivos clientes.

## Responsabilidad
$TITULAR no se hace responsable de los daños derivados de interrupciones del servicio, errores técnicos o del uso indebido del sitio web, ni de los contenidos de sitios de terceros enlazados desde esta web.

## Enlaces
Los enlaces a sitios de terceros se ofrecen solo como información. $TITULAR no controla ni se responsabiliza de su contenido.

## Legislación y jurisdicción
Estas condiciones se rigen por la legislación española. Para cualquier controversia, las partes se someten a los juzgados y tribunales que correspondan conforme a la normativa vigente.
MD],

'/politica-de-privacidad/' => ['Política de privacidad', <<<MD
## Responsable del tratamiento
- **Responsable:** $TITULAR — CIF $CIF
- **Dirección:** $DOM
- **Email:** $MAIL

## Qué datos tratamos y para qué
Tratamos los datos que nos facilitas a través del formulario de contacto, el correo electrónico, el teléfono o WhatsApp (nombre, email, teléfono, empresa y la información de tu consulta) con las siguientes finalidades:

- Responder a tu consulta y enviarte el presupuesto solicitado.
- Gestionar la relación comercial si llegas a ser cliente.
- Cumplir las obligaciones legales que correspondan.

## Legitimación
La base legal es tu **consentimiento** al enviarnos el formulario y, en su caso, la **ejecución de un contrato** o de medidas precontractuales a petición tuya, así como el cumplimiento de obligaciones legales.

## Conservación
Conservamos los datos mientras sean necesarios para atender tu solicitud y la relación comercial, y después durante los plazos legalmente exigidos.

## Destinatarios
No cedemos tus datos a terceros salvo obligación legal. Pueden acceder a ellos los proveedores que nos prestan servicios técnicos (alojamiento web y correo electrónico), con los que tenemos firmados los contratos de encargo de tratamiento correspondientes. Los datos se alojan en servidores ubicados en la Unión Europea.

## Tus derechos
Puedes ejercer tus derechos de acceso, rectificación, supresión, oposición, limitación del tratamiento y portabilidad escribiendo a **$MAIL**, indicando el derecho que deseas ejercer. Si consideras que no hemos atendido correctamente tu solicitud, puedes reclamar ante la Agencia Española de Protección de Datos ([www.aepd.es](https://www.aepd.es)).

## Seguridad
Aplicamos las medidas técnicas y organizativas adecuadas para proteger tus datos frente a pérdidas, accesos no autorizados o alteraciones.
MD],

'/politica-de-cookies/' => ['Política de cookies', <<<MD
## Qué son las cookies
Las cookies son pequeños archivos que un sitio web guarda en tu navegador para que funcione correctamente o para recordar información sobre tu visita.

## Cookies que utiliza esta web
Este sitio web **solo utiliza cookies técnicas**, necesarias para su funcionamiento, que no requieren tu consentimiento:

- **atica_admin:** cookie de sesión del panel de gestión, solo para el personal autorizado. Se elimina al cerrar el navegador.

No utilizamos cookies de análisis ni de publicidad.

## Contenidos de terceros
El **mapa** de la página de contacto se carga desde Google Maps solo cuando pulsas el botón para verlo. En ese momento Google puede instalar sus propias cookies, de acuerdo con su [política de privacidad](https://policies.google.com/privacy).

## Cómo gestionar las cookies
Puedes permitir, bloquear o eliminar las cookies desde la configuración de tu navegador:

- [Google Chrome](https://support.google.com/chrome/answer/95647)
- [Mozilla Firefox](https://support.mozilla.org/es/kb/habilitar-y-deshabilitar-cookies-sitios-web-rastrear-preferencias)
- [Safari](https://support.apple.com/es-es/guide/safari/sfri11471/mac)
- [Microsoft Edge](https://support.microsoft.com/es-es/microsoft-edge/eliminar-cookies-en-microsoft-edge-63947406-40ac-c3b8-57b9-2a946a29ae09)

## Cambios
Si en el futuro añadimos herramientas de análisis o publicidad, actualizaremos esta política y te pediremos tu consentimiento antes de instalarlas.
MD],
];
