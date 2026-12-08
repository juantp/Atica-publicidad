<?php
if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) { http_response_code(404); exit; } // no se abre directamente
/**
 * Artículos programados (diciembre 2026 – marzo 2027).
 * Se añaden UNA sola vez a la base de datos (si no existe ya un artículo con la misma dirección)
 * y se publican solos en su fecha. Después se editan, reprograman o borran desde el panel → Blog.
 * Formato del texto: ## título, ### subtítulo, **negrita**, - lista, [texto](/enlace/)
 */
return [

[
'slug' => 'ideas-marketing-navidad-pequenos-negocios',
'date' => '2026-12-03 09:00:00',
'cover' => 'uploads/blog/marketing-navidad.webp',
'title' => 'Navidad en tu negocio: siete ideas sencillas que sí funcionan',
'meta_title' => 'Ideas de marketing de Navidad para pequeños negocios',
'meta_description' => 'Siete ideas sencillas y baratas para vender más en Navidad: ficha de Google, tarjetas regalo, packs, envoltorio, redes, WhatsApp y clientes de siempre.',
'excerpt' => 'No hace falta un gran presupuesto para notar la Navidad en la caja. Te contamos lo que vemos funcionar cada año en comercios y pequeñas empresas.',
'body' => <<<'MD'
Llevamos muchos diciembres trabajando con comercios y pequeñas empresas de la zona, y si algo hemos aprendido es que la Navidad no se gana con la campaña más cara, sino con la que se prepara a tiempo. Hemos hecho carteles para la Feria del Comercio, campañas como «Yo compro, yo decido» para el comercio de Torre Pacheco y muchas tarjetas, bolsas y escaparates. Estas son las ideas que más vemos funcionar.

## Revisa tu ficha de Google antes que nada

En estas semanas mucha gente busca desde el móvil «abierto hoy» o «tienda de regalos cerca». Si tu ficha de Google tiene el horario de siempre y los festivos cierras, ese cliente se lo encuentra cerrado y no vuelve. Pon los horarios especiales del 24, el 25, el 31 y el 1, sube un par de fotos recientes y publica una novedad contando qué tienes preparado. Son diez minutos.

## Ofrece tarjetas regalo

Siempre hay alguien que no sabe qué regalar. Una tarjeta regalo con tu logo, aunque sea sencilla, le resuelve el problema. Tú cobras ahora y esa persona vuelve en enero, que es cuando más falta hacen las visitas.

## Junta productos en un pack con nombre

Es más fácil vender «el pack de Navidad» que diez ofertas sueltas. Agrupa dos o tres cosas que vayan bien juntas, ponle un nombre que se recuerde y un precio redondo. Funciona en tiendas, en peluquerías, en restaurantes con un menú especial y en casi cualquier negocio.

## Cuida el envoltorio

Una bolsa o una pegatina con tu marca hace que lo que vendes llegue a otra casa como regalo, con tu nombre puesto. No hace falta gastar mucho, basta con que se vea cuidado.

## Publica poco, pero todos los días

Mejor una publicación diaria durante las dos semanas antes de Navidad que cinco el mismo día y luego nada. Enseña lo que tienes, cómo lo preparas, a tu equipo, el escaparate. A la gente le gusta ver lo que hay detrás del mostrador.

## Contesta rápido por WhatsApp

En diciembre se pregunta mucho: si te queda tal talla, a qué hora cierras, si se puede encargar algo. Quien contesta antes, vende. Si no llegas, puedes dejar respuestas rápidas guardadas o, si recibes muchos mensajes, plantearte un [chatbot que atienda fuera de horario](/servicios/chatbot-ia/).

## Escribe a tus clientes de siempre

Es lo más barato y lo que mejor funciona: un mensaje o un correo a quienes ya te conocen, con tu horario de fiestas y lo que tienes preparado. No hace falta que sea perfecto, basta con que sea tuyo.

Si quieres una mano con las tarjetas regalo, la cartelería, las bolsas o las publicaciones de estas semanas, [escríbenos](/contacto/) o pásate por el estudio en Torre Pacheco. Todavía estamos a tiempo.
MD,
],

[
'slug' => 'checklist-digital-empezar-2027',
'date' => '2026-12-17 09:00:00',
'cover' => 'uploads/blog/checklist-2027.webp',
'title' => 'Checklist digital para empezar 2027 con buen pie',
'meta_title' => 'Checklist digital para empezar 2027: web, Google y redes',
'meta_description' => 'Diez comprobaciones rápidas para revisar tu web, tu ficha de Google, tus redes y tus herramientas antes de empezar el año. Una lista práctica para pymes.',
'excerpt' => 'Diez comprobaciones rápidas para revisar tu presencia online antes de empezar el año y no dejar escapar clientes.',
'body' => <<<'MD'
Las últimas semanas del año son un buen momento para revisar cómo está tu negocio en internet. Esta lista te lleva menos de una hora y puede evitarte perder clientes en 2027.

## Tu web

- **¿Carga rápido en el móvil?** Ábrela con los datos del teléfono, no con el wifi de la oficina.
- **¿El teléfono y el WhatsApp se pulsan y funcionan?** Pruébalo tú mismo.
- **¿El formulario de contacto llega?** Envía uno de prueba.
- **¿Tiene el candado (https) y avisos legales y de cookies?**
- **¿Los precios, servicios y fotos están actualizados?**

## Google

- **Ficha de Google Business:** horarios, fotos recientes, servicios y respuesta a todas las reseñas.
- **¿Apareces si buscas tu servicio y tu ciudad?** Por ejemplo, «fontanero en Cartagena». Si no sales, hay trabajo de [SEO](/servicios/marketing-digital/) por hacer.

## Redes sociales

- **Foto de perfil, descripción y enlace a tu web** iguales en todas las redes.
- **Borra o archiva** los perfiles que ya no usas: un perfil abandonado da mala imagen.

## Herramientas

- **Dominio y hosting:** comprueba cuándo caducan. Que la web se caiga por un dominio sin renovar es más habitual de lo que parece.
- **Copias de seguridad:** asegúrate de que existen y de que alguien sabe recuperarlas.
- **Tareas repetitivas:** apunta las que más tiempo te quitan. Muchas se pueden [automatizar con IA](/servicios/automatizacion-ia/).

Si al revisar la lista algo no está como debería, [escríbenos](/contacto/) y lo vemos juntos.
MD,
],

[
'slug' => 'preparar-tienda-online-rebajas',
'date' => '2027-01-07 09:00:00',
'cover' => 'uploads/blog/rebajas-tienda-online.webp',
'title' => 'Cómo preparar tu tienda online para las rebajas',
'meta_title' => 'Cómo preparar tu tienda online para las rebajas',
'meta_description' => 'Consejos prácticos para vender más en rebajas con tu tienda online: precios, stock, envíos, velocidad, redes y recuperación de carritos abandonados.',
'excerpt' => 'Precios, stock, envíos y comunicación: lo que conviene revisar en tu tienda online para que las rebajas se conviertan en ventas.',
'body' => <<<'MD'
Las rebajas de enero atraen mucho tráfico, pero también mucha competencia. Estos son los puntos que marcan la diferencia en una tienda online.

## Precios claros

Muestra el **precio anterior tachado** y el nuevo, y el porcentaje de descuento. Recuerda que, por ley, el precio anterior debe ser el más bajo de los últimos 30 días.

## Stock real

Nada frustra más que comprar algo que no hay. Revisa el inventario y oculta o marca como agotados los productos sin existencias.

## Envíos y devoluciones

Indica plazos de entrega realistas y la política de devoluciones en un lugar visible. Si puedes, ofrece **envío gratuito a partir de un importe**: anima a añadir un producto más.

## Velocidad y móvil

Más de la mitad de las compras se hacen desde el móvil. Comprueba que las páginas de producto cargan rápido y que el proceso de pago es corto y sin sorpresas.

## Una sección de rebajas

Crea una categoría o una página específica de rebajas y enlázala desde la portada. Así el cliente encuentra las ofertas en un clic.

## Comunica las rebajas

- Email a tus clientes el primer día.
- Publicaciones y stories con los productos estrella.
- Novedad en tu ficha de Google Business.

## Recupera carritos abandonados

Muchas personas añaden productos y no terminan la compra. Un email automático recordándoles su carrito recupera una parte de esas ventas.

¿Tu tienda online necesita una puesta a punto o estás pensando en crear una? Mira nuestro servicio de [diseño web y tiendas online](/servicios/diseno-web/).
MD,
],

[
'slug' => 'inteligencia-artificial-pymes-2027',
'date' => '2027-01-21 09:00:00',
'cover' => 'uploads/blog/ia-pymes-2027.webp',
'title' => 'Inteligencia artificial para pymes en 2027: usos reales que ya funcionan',
'meta_title' => 'Inteligencia artificial para pymes en 2027: usos reales',
'meta_description' => 'Usos prácticos de la IA en pequeñas empresas: atención al cliente, presupuestos, contenidos, facturas y análisis de datos. Sin humo y sin saber programar.',
'excerpt' => 'Más allá del ruido: aplicaciones concretas de la inteligencia artificial que ya ahorran tiempo y dinero en pequeñas empresas.',
'body' => <<<'MD'
Se habla mucho de inteligencia artificial, pero ¿qué puede hacer de verdad por una empresa pequeña? Estos son usos que ya funcionan hoy en negocios como el tuyo.

## Atención al cliente 24 horas

Un [chatbot con IA](/servicios/chatbot-ia/) entrenado con la información de tu empresa responde dudas, informa de precios y horarios, toma reservas y te envía los contactos interesados. Atiende de noche, en festivos y en varios idiomas.

## Presupuestos en minutos

A partir de la petición de un cliente, la IA prepara un borrador de presupuesto con tus precios y tu formato. Tú solo lo revisas y lo envías.

## Correo bajo control

Clasifica los correos que llegan, detecta los urgentes y propone respuestas para las consultas habituales.

## Facturas y gastos

Lee las facturas que recibes por email y pasa sus datos a tu hoja de cálculo o a tu programa de contabilidad, sin teclear nada.

## Contenidos para redes y web

Genera borradores de publicaciones, descripciones de productos o textos para tu web, que después adaptas a tu estilo.

## Lo que la IA no debe hacer sola

Decisiones importantes, precios finales o respuestas delicadas a clientes deben pasar siempre por una persona. La IA es una ayudante, no un sustituto.

## ¿Por dónde empezar?

Apunta durante una semana las tareas que más tiempo te quitan. Casi siempre hay dos o tres que se pueden [automatizar](/servicios/automatizacion-ia/) con poco esfuerzo y un ahorro claro. Si quieres, las revisamos contigo sin compromiso: [hablemos](/contacto/).
MD,
],

[
'slug' => 'como-conseguir-resenas-google',
'date' => '2027-02-04 09:00:00',
'cover' => 'uploads/blog/resenas-google.webp',
'title' => 'Cómo conseguir más reseñas en Google (y por qué importan tanto)',
'meta_title' => 'Cómo conseguir más reseñas en Google para tu negocio',
'meta_description' => 'Por qué las reseñas de Google son clave para aparecer en el mapa y ganar clientes, y cómo pedirlas y responderlas bien. Guía práctica para negocios locales.',
'excerpt' => 'Las reseñas deciden muchas compras y ayudan a aparecer en Google Maps. Te contamos cómo pedirlas y responderlas bien.',
'body' => <<<'MD'
Cuando alguien busca un negocio cerca, lo primero que mira son las estrellas. Las reseñas de Google influyen en la decisión del cliente y también en tu posición en el mapa.

## Por qué importan

- **Confianza:** la mayoría de las personas lee reseñas antes de contactar con un negocio.
- **Posicionamiento local:** el número, la nota y la frecuencia de las reseñas son de los factores que más pesan para salir en Google Maps.
- **Información:** te dicen qué valoran tus clientes y qué puedes mejorar.

## Cómo conseguir más reseñas

1. **Pídelas en el momento adecuado:** justo después de entregar un trabajo o cuando el cliente te da las gracias.
2. **Pónselo fácil:** en tu ficha de Google Business, usa la opción «Pedir reseñas» para obtener un enlace directo y envíalo por WhatsApp o email.
3. **Un código QR** en el mostrador, en la factura o en la tarjeta que acompaña al pedido.
4. **Pídelas a todos,** no solo a los clientes más contentos. Las reseñas variadas resultan más creíbles.

Lo que no debes hacer: comprar reseñas, ofrecer regalos a cambio de una valoración o escribirlas tú mismo. Google lo detecta y puede penalizar tu ficha.

## Responde siempre

- **Positivas:** agradece con el nombre del cliente y menciona el servicio. Ayuda a tu posicionamiento.
- **Negativas:** responde con calma, sin discutir, y ofrece una solución por privado. Los futuros clientes valoran más cómo gestionas un problema que la crítica en sí.

¿Quieres mejorar tu ficha de Google y aparecer más en tu zona? Lo trabajamos dentro de nuestro servicio de [marketing digital y SEO](/servicios/marketing-digital/).
MD,
],

[
'slug' => 'chatbot-whatsapp-restaurantes',
'date' => '2027-02-18 09:00:00',
'cover' => 'uploads/blog/chatbot-restaurantes.webp',
'title' => 'Chatbot en WhatsApp para restaurantes: reservas sin descolgar el teléfono',
'meta_title' => 'Chatbot de WhatsApp para restaurantes y hostelería',
'meta_description' => 'Cómo un chatbot con IA en WhatsApp gestiona reservas, responde dudas sobre la carta y los horarios y reduce las llamadas en restaurantes y bares.',
'excerpt' => 'En plena temporada no hay manos para coger el teléfono. Un asistente en WhatsApp toma reservas y responde dudas por ti.',
'body' => <<<'MD'
En hostelería el teléfono suena justo cuando hay más trabajo. Cada llamada sin atender puede ser una mesa vacía. Con la temporada de primavera a la vuelta de la esquina, es buen momento para organizarse.

## Qué hace un chatbot en WhatsApp

- **Toma reservas:** pregunta día, hora y número de personas, comprueba la disponibilidad y confirma.
- **Responde dudas:** horarios, carta, menú del día, opciones sin gluten o veganas, aparcamiento, terraza.
- **Gestiona cambios y cancelaciones,** liberando la mesa para otros clientes.
- **Envía recordatorios** el día de la reserva para reducir los «no shows».
- **Atiende en varios idiomas,** muy útil en zonas turísticas.

## Ventajas para tu negocio

- Menos llamadas en pleno servicio.
- Reservas también a las 2 de la madrugada.
- Toda la información ordenada en un solo sitio.
- El equipo se centra en atender en sala.

## ¿Y si el cliente pide algo especial?

El asistente lo detecta y avisa a una persona del equipo: grupos grandes, celebraciones, alergias graves o quejas siempre pasan a un humano.

## Cómo se pone en marcha

Lo entrenamos con tu carta, tus horarios y tus normas de reserva, lo conectamos a tu WhatsApp y a tu web y lo ajustamos contigo las primeras semanas. Tú no necesitas saber nada de tecnología.

Si tienes un restaurante, bar o alojamiento y quieres verlo funcionando, mira nuestro [chatbot con IA](/servicios/chatbot-ia/) o [pídenos una demostración](/contacto/).
MD,
],

[
'slug' => 'seo-local-aparecer-google-maps',
'date' => '2027-03-04 09:00:00',
'cover' => 'uploads/blog/seo-local-maps.webp',
'title' => 'SEO local: cómo aparecer en Google Maps cuando te buscan en tu ciudad',
'meta_title' => 'SEO local: cómo aparecer en Google Maps en tu ciudad',
'meta_description' => 'Guía práctica de SEO local: ficha de Google Business, reseñas, web, datos de contacto y contenido para aparecer en Google Maps cuando te buscan cerca.',
'excerpt' => 'Qué tienes que cuidar para salir en el mapa de Google cuando alguien busca tu servicio en tu ciudad o en las de alrededor.',
'body' => <<<'MD'
Cuando alguien busca «diseño web en Murcia» o «restaurante cerca de mí», Google muestra primero un mapa con tres negocios. Estar ahí es una de las mejores formas de conseguir clientes locales.

## 1. Ficha de Google Business completa

- **Categoría principal correcta** y categorías secundarias.
- **Descripción** con tus servicios y tu zona.
- **Horario**, incluidos los festivos.
- **Fotos** reales y actualizadas: fachada, interior, equipo y trabajos.
- **Servicios o productos** con una breve descripción.

## 2. Datos idénticos en todas partes

Nombre, dirección y teléfono deben escribirse **exactamente igual** en tu ficha, tu web, tus redes y los directorios donde aparezcas. Las diferencias confunden a Google.

## 3. Reseñas

El número, la nota y la frecuencia de las reseñas influyen mucho. [Te contamos cómo conseguirlas](/blog/como-conseguir-resenas-google/).

## 4. Una web preparada para tu zona

- Tu ciudad y las de alrededor en los textos, de forma natural.
- Una página por cada servicio importante.
- Datos estructurados (schema) de empresa local.
- Velocidad y buena experiencia en el móvil.

## 5. Publica novedades

Las publicaciones en tu ficha de Google y los artículos en tu blog demuestran que el negocio está activo.

## 6. Enlaces locales

Que te enlacen webs de tu zona ayuda: asociaciones de empresarios, ayuntamientos, prensa local, proveedores o clientes.

El SEO local es un trabajo constante, pero sus resultados se mantienen en el tiempo. Si quieres que lo trabajemos por ti, mira nuestro servicio de [marketing digital y SEO](/servicios/marketing-digital/).
MD,
],

[
'slug' => 'rotulacion-vehiculos-publicidad',
'date' => '2027-03-18 09:00:00',
'cover' => 'uploads/blog/rotulacion-vehiculos.webp',
'title' => 'Rotulación de vehículos: publicidad que se mueve contigo',
'meta_title' => 'Rotulación de vehículos de empresa: ventajas y consejos',
'meta_description' => 'Por qué rotular tus furgonetas y coches de empresa es una de las publicidades más rentables, y qué tener en cuenta en el diseño y los materiales.',
'excerpt' => 'Tus vehículos recorren cada día tu zona de trabajo. Bien rotulados, se convierten en tu anuncio más rentable.',
'body' => <<<'MD'
Una furgoneta de empresa recorre cientos de kilómetros al mes por tu zona de trabajo. Si está bien rotulada, la ven miles de personas que pueden necesitar lo que haces.

## Por qué es tan rentable

- **Se paga una vez** y anuncia durante años.
- **Llega a tu zona:** justo donde están tus clientes.
- **Da imagen profesional** al llegar a casa de un cliente.
- **Funciona aparcada:** también anuncia mientras trabajas.

## Claves del diseño

- **Poco texto y grande:** tu nombre, qué haces y un teléfono o tu web. Se lee en segundos.
- **Tu logotipo bien visible** y los colores de tu marca.
- **Contraste:** que se lea de lejos, de día y de noche.
- **Diseño adaptado al vehículo:** puertas, ventanas y relieves cambian la lectura.

## Tipos de rotulación

- **Vinilo de corte:** letras y logotipo. Económico y muy duradero.
- **Vinilo impreso:** imágenes y degradados a todo color.
- **Rotulación integral:** el vehículo completo forrado. Máximo impacto.
- **Imanes:** para vehículos que también se usan de forma particular.

## Materiales e instalación

Usa vinilos de calidad específicos para vehículos: resisten el sol, la lluvia y los lavados, y se retiran sin dañar la pintura. La instalación profesional evita burbujas y despegues.

Diseñamos, imprimimos e instalamos la rotulación de tus vehículos. Mira nuestro servicio de [imprenta y rotulación](/servicios/imprenta-rotulacion/) o [pídenos presupuesto](/contacto/).
MD,
],

];
