<?php
if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) { http_response_code(404); exit; } // no se abre directamente
/**
 * Títulos y descripciones SEO de los trabajos y artículos iniciales.
 * Se copian a la base de datos una sola vez y SOLO en los campos que estén vacíos
 * (lo que escribas en el panel nunca se sobrescribe). Después se editan desde el panel.
 * Título: ~50-60 caracteres. Descripción: ~140-160 caracteres.
 */
return [
'projects' => [
  'medsea-invest' => ['Medsea Invest: identidad corporativa y folletos | Atica', 'Imagen corporativa y folletos para Medsea Invest, inmobiliaria noruega con sede en Torrevieja (Alicante). Diseño gráfico e impresión de Atica Publicidad.'],
  'contigo-siempre' => ['Contigo Siempre: web y plataforma del comercio local | Atica', 'Web y plataforma del comercio de Torre Pacheco para el Ayuntamiento y COEC: directorio de negocios, desarrollo a medida y mantenimiento continuo.'],
  'feria-de-berlin-fruits-logistica' => ['Stand de Guiver Fruits en Fruit Logistica Berlín | Atica', 'Diseño y producción del stand de Guiver Fruits en la feria Fruit Logistica de Berlín. Imagen de marca para una empresa hortofrutícola internacional.'],
  'feria-del-comercio' => ['Feria del Comercio Torre Pacheco: cartel y campaña | Atica', 'Cartel, bolsas y material gráfico de la Feria del Comercio de Torre Pacheco junto a COEC. Diseño de campaña e impresión para el comercio local.'],
  'inseguros' => ['Inseguros: logotipo e identidad corporativa | Atica', 'Logotipo e identidad visual para Inseguros, empresa que defiende al usuario frente a las aseguradoras. Branding y diseño gráfico de Atica Publicidad.'],
  'oel-empresarial' => ['OEL: diseño web para constructora y promotora | Atica', 'Diseño y desarrollo de la web corporativa de OEL, constructora y promotora de ámbito nacional. Web a medida, adaptada a móvil y optimizada para Google.'],
  'guia-de-turismo' => ['Guía turística de Los Alcázares, Mar Menor | Atica', 'Diseño editorial e impresión de la guía turística «Los Alcázares, Mar Menor»: maquetación, fotografía y producción de una guía para visitantes.'],
  'santa-rosalia-resort' => ['Santa Rosalía Resort: web de venta inmobiliaria | Atica', 'Web para la venta de viviendas del resort Santa Rosalía, en el Mar Menor: diseño a medida, fichas de propiedades y captación de contactos.'],
  'villasalada' => ['Villa Salada: web con reservas y gestión de clientes | Atica', 'Web y aplicación a medida para Villa Salada: reservas de clases del club hípico, reservas del restaurante y gestión de clientes en un solo panel.'],
  'prosercam' => ['Prosercam: web corporativa hortofrutícola | Atica', 'Diseño y desarrollo de la web de Prosercam, empresa hortofrutícola del Grupo Campoés. Web corporativa clara, rápida y adaptada a móvil.'],
  'gas-campomar' => ['Gas Campomar: diseño de web corporativa | Atica Publicidad', 'Web corporativa para Gas Campomar, empresa de distribución de gas e instalación de placas solares. Diseño a medida orientado a captar clientes.'],
  'ruta-de-la-tapa' => ['Ruta de la Tapa de Los Alcázares: plano rutero | Atica', 'Diseño e impresión del plano rutero de la Ruta de la Tapa para la Concejalía de Comercio del Ayuntamiento de Los Alcázares.'],
  'shiro-helmets' => ['Shiro Helmets: diseño y maquetación de catálogo | Atica', 'Diseño y maquetación del catálogo de Shiro, fabricante líder de cascos de moto. Diseño editorial de producto listo para imprenta y para web.'],
  'aquario-celebraciones' => ['Aquario Celebraciones: web para salón de eventos | Atica', 'Web corporativa de Aquario Celebraciones, complejo hostelero para bodas y eventos en la Región de Murcia. Diseño visual que transmite la experiencia.'],
  'clemente-spin' => ['Clemente Spin: tienda online de electrodomésticos | Atica', 'Tienda online de electrodomésticos para Clemente Spin: catálogo, ofertas, pagos seguros y gestión de clientes y pedidos desde un panel sencillo.'],
  'armeria-roman' => ['Armería Román: tienda online de armería y caza | Atica', 'Desarrollo de la tienda online de Armería Román: catálogo de productos, ofertas, pagos seguros y gestión de clientes y pedidos.'],
  'te-lo-sirvo' => ['Te lo sirvo: tienda online conectada a Amazon y eBay | Atica', 'Tienda online conectada a Amazon y eBay: catálogo sincronizado, gestión de pedidos y clientes en un solo panel. Comercio electrónico a medida.'],
  'construcciones-y-reformas-sergio-penalver' => ['Construcciones Sergio Peñalver: web en Torre Pacheco | Atica', 'Web corporativa para Construcciones y Reformas Sergio Peñalver, empresa de construcción en Torre Pacheco (Murcia), dentro del programa Kit Digital.'],
  'ejusal-instalaciones-electricas' => ['Ejusal Instalaciones Eléctricas: web Kit Digital | Atica', 'Web corporativa para Ejusal, empresa de instalaciones eléctricas de Torre Pacheco, desarrollada con las ayudas del programa Kit Digital.'],
  'nenuco-torre-pacheco' => ['Nenuco Torre Pacheco: tienda online de puericultura | Atica', 'Tienda online de puericultura para Nenuco Torre Pacheco, creada con el Kit Digital: catálogo, pagos seguros y gestión de pedidos.'],
  'clinica-dental-msb' => ['Clínica Dental MSB Torre Pacheco: diseño web | Atica', 'Web para la Clínica Dental MSB de Torre Pacheco, desarrollada con el Kit Digital: tratamientos, equipo y contacto fácil para nuevos pacientes.'],
  'acruz-fisios' => ['Acruz Fisios: web para clínica de fisioterapia | Atica', 'Web para Acruz Fisios, clínica de fisioterapia en Torre Pacheco, creada con el programa Kit Digital: servicios, equipo y citas.'],
  'glamour-torre-pacheco' => ['Glamour Torre Pacheco: tienda online de moda | Atica', 'Tienda online de moda para Glamour Torre Pacheco, desarrollada con el Kit Digital: catálogo por tallas, pagos seguros y envíos.'],
  'agrocertia' => ['Agrocertia: web de gestión energética agrícola | Atica', 'Diseño y desarrollo de la web de Agrocertia, empresa de asesoramiento y gestión energética para el sector agrícola. Web clara y orientada a contacto.'],
  'ribeiro-y-montesinos-asesores' => ['Ribeiro y Montesinos Asesores: web para asesoría | Atica', 'Web para Ribeiro y Montesinos Asesores, asesoría en Torrevieja (Alicante), desarrollada con el programa Kit Digital.'],
  'la-casa-de-cecilia-decoracion' => ['La Casa de Cecilia: tienda online de decoración | Atica', 'Tienda online de decoración para La Casa de Cecilia en Torre Pacheco, creada con el Kit Digital: catálogo, pagos seguros y envíos.'],
  'gestimur' => ['Gestimur: diseño web para gestoría en Murcia | Atica', 'Web para Gestimur, gestoría en Murcia, desarrollada con el programa Kit Digital: servicios claros y formulario de contacto para captar clientes.'],
  'yo-compro-yo-decido' => ['Campaña «Yo compro, yo decido» para el comercio | Atica', 'Diseño de la campaña de marquesinas «Yo compro, yo decido» para la Concejalía de Comercio del Ayuntamiento de Torre Pacheco.'],
  'gastrobar-6-sentidos' => ['Gastrobar 6 Sentidos: web para restaurante | Atica', 'Diseño y desarrollo de la web de Gastrobar 6 Sentidos, restaurante en Altaona (Murcia): carta, reservas y una imagen que abre el apetito.'],
],
'posts' => [
  'cuanto-cuesta-una-pagina-web' => ['¿Cuánto cuesta una página web en 2026? Precios y claves', 'Qué influye en el precio de una página web, tipos de proyecto (corporativa, tienda online, a medida) y cómo pedir un presupuesto que puedas comparar.'],
  'chatbot-inteligencia-artificial-empresas' => ['Chatbot con IA para empresas: qué es y cuánto cuesta', 'Cómo funciona un chatbot con inteligencia artificial en tu web y WhatsApp, qué puede hacer por tu negocio y cuánto cuesta ponerlo en marcha.'],
  'tareas-automatizar-ia-pyme' => ['5 tareas que puedes automatizar con IA en tu pyme', 'Correos, presupuestos, facturas, datos y redes sociales: cinco tareas que la inteligencia artificial puede hacer por ti sin que sepas programar.'],
],
];
