<?php
// Textos de la página de producto Quality Reporting Hub 360: traducción al español del texto italiano (fuente: documento IBS Lab "Testi completi")
return [
    'title' => 'Quality Reporting Hub 360 para el reporting regulatorio',
    'subtitle' => '¿Conoces el estado de salud de vuestras notificaciones?',
    'intro' => [
        'Quality Reporting Hub 360 (QRH360) es la plataforma de cumplimiento financiero de IBS Lab para bancos e intermediarios financieros que gestionan notificaciones EMIR, SFTR y MiFIR. Ofrece a los equipos de Compliance y Operations un único entorno para controlar los datos antes del envío, supervisar los flujos, analizar los rechazos y consultar el histórico de las verificaciones.',
        'Cuando los datos proceden de varios sistemas, reconstruir el origen de un error puede requerir verificaciones en distintas fuentes. Quality Reporting Hub 360 conecta los controles, las notificaciones y sus resultados, de modo que el equipo puede saber qué flujos requieren atención y dónde intervenir.',
    ],
    'cta' => 'Solicita una demo',

    'doubt_title' => 'El coste de la duda en el reporting regulatorio',
    'doubt_intro' => 'Con requisitos como los de EMIR Refit, incluso un proceso de envío que funciona puede dejar áreas sin visibilidad. Cuatro preguntas ayudan a Compliance y Operations a entender dónde intervenir.',
    'doubts' => [
        ['title' => 'Controles tardíos o parciales', 'text' => '¿Las verificaciones se limitan a muestras de notificaciones ya enviadas o solo se inician después de una reclamación? Si el control llega tarde, los errores recurrentes pueden aflorar durante solicitudes de aclaración o inspecciones.'],
        ['title' => 'Calidad del dato en origen', 'text' => '¿Puedes detectar datos incoherentes y campos obligatorios ausentes antes del envío? Los errores pueden generar rechazos de los Trade Repository, además de correcciones y nuevos envíos.'],
        ['title' => 'Sistemas heredados y actualizaciones normativas', 'text' => '¿Cuánto tiempo pasa entre una nueva especificación técnica o Q&A de ESMA y la actualización de los controles? Las dependencias de las versiones de software pueden retrasar la adaptación y aumentar el riesgo de envíos no conformes o de interrupciones.'],
        ['title' => 'Sistemas e información fragmentados', 'text' => '¿Tienes una vista única de las notificaciones, los rechazos y las anomalías abiertas? Si la información está repartida entre varias aplicaciones, reconstruir el panorama requiere más tiempo y dificulta la coordinación de las intervenciones.'],
    ],

    'benefits_eyebrow' => 'Gestión de las anomalías de cumplimiento',
    'benefits_title' => 'Qué cambia en el trabajo diario',
    'benefits' => [
        ['title' => 'Una única vista de los flujos', 'text' => 'Al inicio de la jornada, el equipo consulta los resultados de las notificaciones e identifica las anomalías abiertas desde el mismo panel. En la demo se puede medir cuánto tiempo se necesita para obtener el panorama de los flujos que hay que verificar.'],
        ['title' => 'Controles antes del envío', 'text' => 'Si falta un campo obligatorio, el control señala el dato que hay que corregir antes de la transmisión. Se pueden contar las anomalías interceptadas en esta fase y supervisar los rechazos atribuibles al mismo error.'],
        ['title' => 'Gestión de los rechazos', 'text' => 'Cuando un Trade Repository rechaza una notificación, el equipo consulta el motivo del rechazo junto con los datos afectados. Se puede medir el tiempo necesario para llegar a la causa.'],
        ['title' => 'Evidencias para las verificaciones', 'text' => 'Durante una auditoría interna, el equipo recupera la notificación, los controles realizados y la respuesta recibida. Se puede verificar qué evidencias están disponibles y cuánto tiempo se necesita para reconstruir el caso.'],
        ['title' => 'Conciliación automática', 'text' => 'La plataforma compara los datos de las operaciones y de las garantías con las respuestas disponibles, según las reglas configuradas. El equipo puede centrarse en las diferencias residuales. En la demo se puede verificar cuántas posiciones se emparejan y cuántas requieren un análisis manual.'],
        ['title' => 'Actualizaciones de los controles', 'text' => 'Cuando cambia una regla, IBS Lab acompaña al equipo en el análisis de las especificaciones y en la actualización de los controles aplicables. Un indicador útil es el tiempo entre la identificación del cambio y la disponibilidad del control actualizado.'],
        ['title' => 'Trazabilidad y exportación para las auditorías', 'text' => 'El histórico de los informes enviados y recibidos ayuda a reconstruir el recorrido de una notificación y a preparar las evidencias requeridas. En la demo se puede verificar qué datos se pueden exportar y cuánto tiempo se necesita para recuperarlos.'],
    ],

    'health_title' => 'Una vista del estado de salud del reporting',
    'health_text' => '¿Qué flujos se han procesado? ¿Qué anomalías siguen abiertas? ¿En qué notificaciones hay que intervenir? Quality Reporting Hub 360 permite consultar esta información en el mismo entorno. IBS Lab acompaña a la entidad en la lectura de los resultados para distinguir los episodios aislados de los problemas recurrentes y decidir dónde intervenir.',
    'steps_title' => 'El flujo de control en cuatro fases',
    'steps' => [
        ['title' => 'Pre-matching y validación', 'text' => 'Identificación de datos incompletos o incoherentes antes del envío.'],
        ['title' => 'Control continuo', 'text' => 'Supervisión de posiciones, flujos, resultados e indicadores de calidad desde el panel.'],
        ['title' => 'Conciliación automática', 'text' => 'Emparejamiento de los datos con las respuestas de los Trade Repository y de las contrapartes, cuando proceda.'],
        ['title' => 'Trazabilidad y reporting', 'text' => 'Consulta del histórico y preparación de evidencias para auditorías y verificaciones.'],
    ],
    // Las imágenes van en assets/img/compliance-hub/ con estos nombres: la sección aparece solo cuando existen
    'screens' => [
        ['file' => 'schermata-1-dashboard', 'title' => 'Panel', 'text' => 'La vista de resumen muestra el estado de los flujos y las anomalías abiertas. Desde aquí el equipo identifica la notificación que hay que verificar.'],
        ['file' => 'schermata-2-dettaglio', 'title' => 'Detalle del control', 'text' => 'El control señala el campo obligatorio ausente e indica la regla que ha generado la anomalía.'],
        ['file' => 'schermata-3-esito', 'title' => 'Resultado e histórico', 'text' => 'Tras la corrección y el envío, el equipo consulta el resultado recibido y encuentra en el histórico el control que había detectado el problema.'],
    ],
    'screen_label' => 'Pantalla',
    'screen_note' => 'Pantalla de Quality Reporting Hub 360 con datos de demostración',

    'offer_title' => 'Plataforma, soporte operativo y control de calidad',
    'offer' => [
        ['title' => 'Quality Reporting Hub 360', 'text' => 'La plataforma reúne los flujos y los resultados del reporting, aplica las reglas de validación configuradas y permite consultar el histórico de los controles.'],
        ['title' => 'Soporte operativo', 'text' => 'Acompañamos a Compliance y Operations en el análisis de los flujos, en la gestión de las anomalías y en la traducción de las actualizaciones normativas en controles operativos.'],
        ['title' => 'Control de calidad del dato', 'text' => 'Analizamos las notificaciones transmitidas y los resultados recibidos para identificar errores recurrentes, verificar la eficacia de los controles y definir las prioridades de intervención.'],
    ],
    'regimes_title' => 'Las funciones por ámbito normativo',
    'regimes' => [
        ['title' => 'EMIR', 'text' => 'Gestión del reporting de derivados ETD y OTC en el ámbito de EMIR Refit, emparejamiento de los identificadores UTI, seguimiento de los eventos del ciclo de vida, análisis de los resultados y conciliación automática con los Trade Repository.'],
        ['title' => 'SFTR', 'text' => 'Validación y control de los datos de operaciones con pacto de recompra (repo), préstamo de valores y collateral swap. Análisis de los rechazos y verificaciones sobre los datos de las garantías.'],
        ['title' => 'MiFID II / MiFIR', 'text' => 'Controles de exactitud y completitud y seguimiento de los resultados del transaction reporting ante la autoridad nacional competente (NCA), directamente o a través de un ARM según el flujo. Verificaciones sobre la transparencia post-negociación a través de un APA, cuando estén previstas en el alcance del servicio.'],
    ],
    'features_title' => 'Integración, análisis y actualizaciones',
    'features' => [
        ['title' => 'Integración con los sistemas bancarios', 'text' => 'La plataforma se integra mediante API con los sistemas de front y back office y admite la normalización de los formatos de datos, incluidos los ISO 20022, según el alcance de la integración.'],
        ['title' => 'Análisis de anomalías con IA', 'text' => 'Los algoritmos de inteligencia artificial apoyan el análisis de las anomalías y las actividades de control y supervisión.'],
        ['title' => 'Quality Check end-to-end', 'text' => 'El control de calidad abarca la completitud, la coherencia y la trazabilidad de los datos antes, durante y después de la transmisión. El análisis de los rechazos y de las anomalías recurrentes ayuda a preparar las evidencias y a responder a las solicitudes de aclaración.'],
        ['title' => 'Actualizaciones normativas', 'text' => 'IBS Lab sigue la evolución de las especificaciones y de las Q&A de ESMA y evalúa cómo incorporar los cambios en los controles y en los flujos afectados.'],
    ],

    'faq_title' => 'Preguntas frecuentes',
    'faq' => [
        ['q' => '¿Cómo funciona Quality Reporting Hub 360?', 'a' => 'Reúne controles, anomalías y resultados, y permite seguir el recorrido de una notificación.'],
        ['q' => '¿Cómo se integra con nuestros sistemas?', 'a' => 'Partimos de los sistemas de origen y de los flujos en uso para definir las interfaces, los datos que hay que obtener y los controles que hay que configurar.'],
        ['q' => '¿Podemos empezar con un solo flujo?', 'a' => 'En la fase de análisis definimos juntos el alcance inicial, empezando por el flujo prioritario.'],
        ['q' => '¿Qué soporte ofrece IBS Lab tras la puesta en marcha?', 'a' => 'El acompañamiento puede incluir el análisis de las anomalías, las verificaciones periódicas y la actualización de los controles, según el servicio acordado.'],
        ['q' => '¿Qué veremos en la demo?', 'a' => 'Seguiremos una notificación desde la validación de los datos hasta los resultados, mostrando dónde encontrar las anomalías y el histórico de las verificaciones.'],
    ],

    'closing' => 'Solicita una demo personalizada de 30 minutos con los especialistas de IBS Lab. Seguiremos el flujo que elijas, desde la validación de los datos hasta el resultado del envío.',
    'closing_info' => 'Para más información, escribe a',
];
