<?php
if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) { http_response_code(404); exit; } // no se abre directamente
/**
 * Páginas de zona (SEO local). Cada una con contenido propio: no duplicar textos entre ciudades.
 * - projects: direcciones de trabajos de esa zona (se muestran los que existan y estén publicados).
 * - match: palabras para encontrar más trabajos de la zona por su texto.
 * Título y descripción para Google: editables en Panel → SEO.
 */
return [

'agencia-publicidad-torre-pacheco' => [
  'name' => 'Torre Pacheco',
  'region' => 'Región de Murcia',
  'seo_title' => 'Agencia de Publicidad y Diseño Web en Torre Pacheco · Atica',
  'seo_desc'  => 'Agencia de publicidad en Torre Pacheco desde 2002: diseño web, imprenta, rotulación, marketing y software para empresas del Campo de Cartagena.',
  'h1' => 'Agencia de publicidad y diseño web en Torre Pacheco',
  'lead' => 'Estamos en la Vereda de Orihuela desde 2002. Diseñamos, imprimimos, programamos y hacemos marketing para negocios de Torre Pacheco, Roldán, Balsicas, San Cayetano, Dolores de Pacheco y todo el Campo de Cartagena.',
  'intro' => "Somos de aquí. Conocemos el comercio del pueblo, las empresas agrícolas y de exportación, la hostelería y los profesionales que dan vida al municipio, porque llevamos más de veinte años trabajando con ellos.\n\nHemos hecho las campañas del comercio local con el Ayuntamiento y la asociación de comerciantes, webs y tiendas online para negocios del centro y muchos de los rótulos, catálogos y tarjetas que ves cada día por la calle. Para ti eso significa algo muy práctico: puedes pasarte por el estudio, ver las pruebas impresas en mano y hablar siempre con la misma persona.",
  'focus' => [
    ['Comercio local', 'Tiendas online, fichas de Google, cartelería y campañas para vender más en el pueblo y fuera de él.'],
    ['Empresas agrícolas y de exportación', 'Webs en varios idiomas, catálogos, stands para ferias como Fruit Logistica y aplicaciones de gestión.'],
    ['Hostelería', 'Cartas, webs con reservas, rotulación y chatbots que atienden por WhatsApp en plena temporada.'],
    ['Profesionales y clínicas', 'Webs claras, citas online y una buena ficha de Google para que te encuentren tus vecinos.'],
  ],
  'nearby' => ['Roldán', 'Balsicas', 'San Cayetano', 'Dolores de Pacheco', 'El Jimenado', 'Los Alcázares', 'San Javier', 'Fuente Álamo'],
  'access' => 'Nuestro estudio está en Torre Pacheco: ven cuando quieras, con cita o sin ella.',
  'projects' => ['nenuco-torre-pacheco', 'glamour-torre-pacheco', 'clinica-dental-msb', 'acruz-fisios', 'construcciones-y-reformas-sergio-penalver', 'ejusal-instalaciones-electricas', 'la-casa-de-cecilia-decoracion', 'colorq-torre-pacheco', 'contigo-siempre', 'feria-del-comercio', 'yo-compro-yo-decido'],
  'match' => ['torre pacheco', 'torre-pacheco', 'roldán', 'balsicas'],
  'faqs' => [
    ['¿Puedo ir al estudio a ver el trabajo?', 'Claro. Estamos en la Vereda de Orihuela, 33. Te recomendamos llamar antes para asegurarte de que te atendemos sin esperas.'],
    ['¿Hacéis también la impresión y la instalación de rótulos?', 'Sí. Diseñamos, imprimimos e instalamos: rótulos de fachada, vinilos, lonas, rotulación de vehículos y señalética en todo el municipio y alrededores.'],
    ['¿Ayudáis con el Kit Digital a negocios de Torre Pacheco?', 'Somos Agente Digitalizador oficial y hemos hecho muchos proyectos con Kit Digital en el municipio. Si se abre una nueva convocatoria, te avisamos si te apuntas a nuestra lista.'],
  ],
  'neighbors' => ['diseno-web-cartagena', 'diseno-web-murcia', 'diseno-web-torrevieja'],
],

'diseno-web-murcia' => [
  'name' => 'Murcia',
  'region' => 'Región de Murcia',
  'seo_title' => 'Diseño Web en Murcia: Webs, Tiendas Online y SEO · Atica',
  'seo_desc'  => 'Diseño web en Murcia a medida: webs corporativas, tiendas online, software y SEO local para empresas de Murcia, Molina de Segura y la Vega del Segura.',
  'h1' => 'Diseño web y publicidad en Murcia',
  'lead' => 'Webs, tiendas online, aplicaciones a medida y marketing para empresas de Murcia capital, Molina de Segura, Alcantarilla, Las Torres de Cotillas y toda la Vega del Segura.',
  'intro' => "En Murcia la competencia por aparecer en Google es fuerte: hay muchas agencias y muchas empresas buscando lo mismo. Por eso no te proponemos una web bonita sin más, sino una web pensada para que te encuentren cuando alguien busca lo que haces en Murcia, y para que esa visita acabe en una llamada o un presupuesto.\n\nTrabajamos con despachos profesionales, gestorías, clínicas, restaurantes, inmobiliarias y empresas industriales de la capital y los municipios de alrededor. Estamos a unos 35 minutos, en Torre Pacheco: nos reunimos contigo en persona cuando hace falta y el resto lo resolvemos por videollamada, teléfono o WhatsApp.",
  'focus' => [
    ['Webs que posicionan en Murcia', 'Estructura, textos y datos de empresa pensados para búsquedas locales, desde el primer día.'],
    ['Tiendas online', 'Catálogo, pagos seguros y envíos para vender en Murcia y en toda España.'],
    ['Software a medida', 'Aplicaciones para gestionar clientes, citas, pedidos o expedientes sin hojas de cálculo.'],
    ['SEO local y Google Ads', 'Ficha de Google, reseñas y campañas para captar clientes en la capital y su área.'],
  ],
  'nearby' => ['Molina de Segura', 'Alcantarilla', 'Las Torres de Cotillas', 'Santomera', 'Beniel', 'El Palmar', 'Espinardo', 'Alhama de Murcia'],
  'access' => 'Estamos en Torre Pacheco, a unos 35 minutos de Murcia. Vamos a tu empresa cuando lo necesites.',
  'projects' => ['gestimur', 'gastrobar-6-sentidos', 'aquario-celebraciones', 'juan-miguel-acosta-fisioterapeuta', 'agrocertia', 'oel-empresarial'],
  'match' => ['en murcia', 'murcia capital', 'molina de segura', 'alcantarilla', 'altaona'],
  'faqs' => [
    ['¿Cuánto cuesta una página web en Murcia?', 'Depende del tipo de web y de lo que tenga que hacer. Te enviamos un presupuesto cerrado y detallado en 24-48 horas, sin compromiso y sin costes ocultos.'],
    ['¿Os desplazáis a Murcia para las reuniones?', 'Sí. Estamos a unos 35 minutos y nos acercamos a tu empresa para la primera reunión o cuando haga falta. El seguimiento suele hacerse por videollamada o teléfono.'],
    ['¿Me ayudáis a salir en Google cuando buscan en Murcia?', 'Sí. Cada web sale con la base de SEO local hecha, y si quieres seguimos trabajando tu ficha de Google, tus reseñas y tus contenidos para mejorar posiciones mes a mes.'],
  ],
  'neighbors' => ['diseno-web-cartagena', 'agencia-publicidad-torre-pacheco', 'diseno-web-alicante'],
],

'diseno-web-cartagena' => [
  'name' => 'Cartagena',
  'region' => 'Región de Murcia',
  'seo_title' => 'Diseño Web en Cartagena y el Mar Menor · Atica Publicidad',
  'seo_desc'  => 'Diseño web, publicidad y marketing en Cartagena, La Manga y el Mar Menor: webs para turismo, hostelería, náutica, inmobiliarias y comercio local.',
  'h1' => 'Diseño web y publicidad en Cartagena y el Mar Menor',
  'lead' => 'Webs, reservas online, rotulación y marketing para empresas de Cartagena, La Manga, Los Alcázares, San Javier, San Pedro del Pinatar y todo el entorno del Mar Menor.',
  'intro' => "En la costa el año no es igual todos los meses: en temporada no hay manos para atender el teléfono y en invierno hay que buscar al cliente. Por eso en Cartagena y el Mar Menor trabajamos mucho con webs que reservan solas, chatbots que responden por WhatsApp en varios idiomas y campañas que se encienden cuando toca.\n\nHemos trabajado para ayuntamientos de la comarca, como el de Los Alcázares, para promociones inmobiliarias junto al Mar Menor y para empresas de alquiler, hostelería y ocio. Estamos a unos 25 minutos de Cartagena: nos movemos por la zona a diario.",
  'focus' => [
    ['Turismo y alquiler vacacional', 'Webs con reservas, varios idiomas y conexión con tu calendario.'],
    ['Hostelería y ocio', 'Cartas, webs, rotulación y un chatbot que atiende reservas en plena temporada.'],
    ['Inmobiliarias y promociones', 'Webs con fichas de inmuebles y captación de contactos, también para compradores extranjeros.'],
    ['Comercio y servicios', 'Ficha de Google, tienda online y publicidad local en Cartagena y su comarca.'],
  ],
  'nearby' => ['La Manga del Mar Menor', 'Los Alcázares', 'San Javier', 'San Pedro del Pinatar', 'La Unión', 'Mazarrón', 'Fuente Álamo', 'Los Urrutias'],
  'access' => 'Estamos en Torre Pacheco, a unos 25 minutos de Cartagena y a 10 del Mar Menor.',
  'projects' => ['santa-rosalia-resort', 'mar-menor-mobility', 'guia-de-turismo', 'ruta-de-la-tapa', 'villasalada'],
  'match' => ['cartagena', 'mar menor', 'los alcázares', 'la manga', 'san javier', 'san pedro del pinatar'],
  'faqs' => [
    ['¿Podéis hacer una web en varios idiomas?', 'Sí. En la costa es muy habitual: preparamos la web en español, inglés u otros idiomas, con textos adaptados y no simples traducciones automáticas.'],
    ['¿Se pueden recibir reservas online desde la web?', 'Sí. Podemos integrar reservas de alojamiento, alquiler, mesas o actividades, con pago online y avisos automáticos al cliente.'],
    ['¿Trabajáis con ayuntamientos y asociaciones?', 'Sí. Hemos hecho guías turísticas, planos, campañas de comercio y webs para administraciones y asociaciones de la comarca.'],
  ],
  'neighbors' => ['agencia-publicidad-torre-pacheco', 'diseno-web-murcia', 'diseno-web-torrevieja'],
],

'diseno-web-alicante' => [
  'name' => 'Alicante',
  'region' => 'Provincia de Alicante',
  'seo_title' => 'Diseño Web en Alicante y Elche: Webs y Marketing · Atica',
  'seo_desc'  => 'Diseño web, tiendas online, software a medida y marketing para empresas de Alicante, Elche, Santa Pola y Crevillent. Presupuesto cerrado en 24-48 h.',
  'h1' => 'Diseño web y marketing en Alicante y Elche',
  'lead' => 'Webs, tiendas online, aplicaciones a medida y publicidad para empresas de Alicante, Elche, Santa Pola, Crevillent, San Vicente del Raspeig y el resto de la provincia.',
  'intro' => "La provincia de Alicante tiene un tejido empresarial muy variado: calzado y textil en Elche y la Vega, turismo en la costa, comercio, logística y servicios en la capital. Lo que suelen pedirnos las empresas de aquí es muy concreto: vender online más allá de su zona, atender a clientes extranjeros y quitarse trabajo administrativo de encima.\n\nAhí es donde encajamos: tiendas online preparadas para vender en toda España y Europa, aplicaciones a medida para pedidos y clientes, y chatbots e inteligencia artificial para atender y automatizar. Estamos en Torre Pacheco, a una hora de Alicante: hacemos la primera reunión en persona y el día a día por videollamada, con la misma persona de principio a fin.",
  'focus' => [
    ['Tiendas online para vender fuera', 'Catálogo, pagos, envíos y varios idiomas para llegar más allá de la provincia.'],
    ['Industria y distribución', 'Aplicaciones de pedidos, stock y clientes conectadas con tu web y tu facturación.'],
    ['Turismo y servicios', 'Webs claras en varios idiomas, reservas y atención automática por WhatsApp.'],
    ['Marca e imagen', 'Logotipo, catálogos, packaging y stands para ferias del sector.'],
  ],
  'nearby' => ['Elche', 'Santa Pola', 'Crevillent', 'San Vicente del Raspeig', 'El Campello', 'Sant Joan d’Alacant', 'Mutxamel', 'Novelda'],
  'access' => 'Estamos en Torre Pacheco, a una hora de Alicante y a unos 50 minutos de Elche.',
  'projects' => ['ribeiro-y-montesinos-asesores', 'medsea-invest', 'te-lo-sirvo', 'clemente-spin', 'armeria-roman'],
  'match' => ['alicante', 'elche', 'santa pola', 'crevillent'],
  'faqs' => [
    ['¿Trabajáis con empresas de Alicante aunque estéis en Murcia?', 'Sí. Una buena parte de nuestro trabajo se hace online, y nos desplazamos a Alicante o Elche para las reuniones importantes. Tendrás siempre una persona de contacto directa.'],
    ['¿Podéis hacer una tienda online que venda en toda España?', 'Sí. Preparamos la tienda con pagos seguros, envíos nacionales e internacionales y la conectamos con marketplaces como Amazon si te interesa.'],
    ['¿Cuánto se tarda en tener la web lista?', 'Una web corporativa suele estar lista en 3-5 semanas. Tiendas online y aplicaciones a medida dependen del alcance; te damos un calendario desde el primer día.'],
  ],
  'neighbors' => ['diseno-web-torrevieja', 'diseno-web-murcia', 'diseno-web-cartagena'],
],

'diseno-web-torrevieja' => [
  'name' => 'Torrevieja',
  'region' => 'Provincia de Alicante',
  'seo_title' => 'Diseño Web en Torrevieja, Orihuela y Vega Baja · Atica',
  'seo_desc'  => 'Diseño web, publicidad y marketing en Torrevieja, Orihuela Costa, Pilar de la Horadada y la Vega Baja. Webs en varios idiomas para clientes extranjeros.',
  'h1' => 'Diseño web y publicidad en Torrevieja y la Vega Baja',
  'lead' => 'Webs, marketing e imagen de marca para empresas de Torrevieja, Orihuela, Orihuela Costa, Pilar de la Horadada, Guardamar, Rojales y toda la Vega Baja del Segura.',
  'intro' => "En Torrevieja y la costa de la Vega Baja una gran parte de los clientes son residentes extranjeros y compradores de vivienda de toda Europa. Eso cambia cómo tiene que ser una web: varios idiomas bien escritos, fotos que vendan, formularios sencillos y una respuesta rápida, a menudo por WhatsApp.\n\nHemos trabajado con inmobiliarias, asesorías e inversores de la zona, y conocemos bien lo que necesitan: webs de inmuebles que se actualizan fácilmente, captación de contactos y una imagen profesional que transmita confianza a quien compra desde lejos. Estamos a unos 35 minutos, en Torre Pacheco, justo al otro lado del límite con Murcia.",
  'focus' => [
    ['Inmobiliarias', 'Webs con fichas de inmuebles, filtros, varios idiomas y captación de contactos.'],
    ['Asesorías y servicios a extranjeros', 'Webs claras en inglés y otros idiomas, citas online y atención por WhatsApp.'],
    ['Hostelería y turismo', 'Cartas, reservas y chatbots que responden en el idioma del cliente.'],
    ['Imagen de marca', 'Logotipos, folletos y presentaciones para inversores y compradores.'],
  ],
  'nearby' => ['Orihuela', 'Orihuela Costa', 'Pilar de la Horadada', 'Guardamar del Segura', 'Rojales', 'Almoradí', 'Callosa de Segura', 'San Miguel de Salinas'],
  'access' => 'Estamos en Torre Pacheco, a unos 35 minutos de Torrevieja y a 25 de Pilar de la Horadada.',
  'projects' => ['ribeiro-y-montesinos-asesores', 'medsea-invest', 'inmobiliaria-ocea-rise-real-estate', 'software-de-gestion-de-alquileres-para-una-inmobiliaria'],
  'match' => ['torrevieja', 'orihuela', 'pilar de la horadada', 'guardamar', 'vega baja'],
  'faqs' => [
    ['¿Hacéis webs en inglés y otros idiomas?', 'Sí. Es lo habitual en la zona. Preparamos los textos adaptados a cada idioma y la web detecta y ofrece el idioma del visitante.'],
    ['¿Tenéis experiencia con inmobiliarias?', 'Sí. Hemos hecho webs y software de gestión para inmobiliarias e inversores, con fichas de inmuebles, gestión de alquileres y captación de compradores.'],
    ['¿Os acercáis a Torrevieja u Orihuela para reunirnos?', 'Sí. Estamos a unos 35 minutos y vamos a tu oficina cuando hace falta. El resto del proyecto lo seguimos contigo por teléfono, WhatsApp o videollamada.'],
  ],
  'neighbors' => ['diseno-web-alicante', 'diseno-web-cartagena', 'agencia-publicidad-torre-pacheco'],
],

];
