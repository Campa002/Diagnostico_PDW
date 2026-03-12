-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 12-03-2026 a las 18:38:05
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `voces_memoria`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `contactos`
--

CREATE TABLE `contactos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `mensaje` text NOT NULL,
  `fecha_envio` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `contactos`
--

INSERT INTO `contactos` (`id`, `nombre`, `email`, `mensaje`, `fecha_envio`) VALUES
(3, 'Luciano', 'luchocampanelli1@gmail.com', 'adasdasdsa', '2026-03-12 14:37:43');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `eventos`
--

CREATE TABLE `eventos` (
  `id` int(11) NOT NULL,
  `fecha` varchar(30) NOT NULL,
  `titulo` varchar(150) NOT NULL,
  `descripcion` text NOT NULL,
  `imagen_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `eventos`
--

INSERT INTO `eventos` (`id`, `fecha`, `titulo`, `descripcion`, `imagen_url`) VALUES
(1, '24 Mar 1976', 'Golpe de Estado', 'La Junta Militar conformada por Videla, Massera y Agosti derroca al gobierno constitucional de María Estela Martínez de Perón. Comienza el Proceso de Reorganización Nacional.', NULL),
(2, '1976', 'Operación Cóndor', 'Coordinación represiva entre las dictaduras del Cono Sur: Argentina, Chile, Uruguay, Brasil, Paraguay y Bolivia para perseguir, secuestrar y asesinar opositores políticos más allá de las fronteras.', NULL),
(3, '1976–1983', 'Centros Clandestinos de Detención', 'Funcionaron más de 500 centros clandestinos en todo el país. La ESMA fue el más emblemático, con capacidad para 1.500 detenidos. Se estima que pasaron por ella unas 5.000 personas.', NULL),
(4, '30 Abr 1977', 'Primera Ronda de las Madres', 'Catorce madres de desaparecidos comienzan a caminar en círculo en la Plaza de Mayo con pañuelos blancos, desafiando la prohibición de reunirse. Nace el movimiento símbolo de resistencia.', NULL),
(5, '1977', 'Fundación de Abuelas de Plaza de Mayo', 'Un grupo de abuelas comienza la búsqueda de sus nietos apropiados ilegalmente durante la dictadura. Hasta hoy han recuperado la identidad de más de 130 nietos.', NULL),
(6, 'Jun 1978', 'Mundial de Fútbol Argentina 78', 'La dictadura usa el Mundial como propaganda internacional. Mientras Argentina salía campeón en el Monumental, en la ESMA —a metros del estadio— continuaban las torturas y los vuelos de la muerte.', NULL),
(7, '1978', 'Los Vuelos de la Muerte', 'Detenidos-desaparecidos eran arrojados vivos al Río de la Plata desde aviones militares. El represor Adolfo Scilingo confesó esta práctica en 1995. Cientos de personas fueron asesinadas de esta manera.', NULL),
(8, 'Abr 1982', 'Guerra de Malvinas', 'La Junta invade las Islas Malvinas intentando recuperar popularidad. La derrota ante el Reino Unido precipita el colapso del régimen. Mueren más de 600 soldados argentinos, muchos conscriptos jóvenes.', NULL),
(9, '1983', 'Ley de Autoamnistía', 'Antes de entregar el poder, la Junta dicta la Ley de Pacificación Nacional intentando protegerse de futuros juicios. El gobierno democrático la anuló inmediatamente al asumir.', NULL),
(10, '10 Dic 1983', 'Retorno de la Democracia', 'Raúl Alfonsín asume la presidencia. Se crea la CONADEP que documenta 8.960 desaparecidos en el informe Nunca Más. En 1985 se realiza el histórico Juicio a las Juntas Militares.', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `testimonios`
--

CREATE TABLE `testimonios` (
  `id` int(11) NOT NULL,
  `nombre_fuente` varchar(200) NOT NULL,
  `texto_testimonio` text NOT NULL,
  `fecha_carga` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `testimonios`
--

INSERT INTO `testimonios` (`id`, `nombre_fuente`, `texto_testimonio`, `fecha_carga`) VALUES
(1, 'Testimonio de Adriana Calvo — sobreviviente del centro clandestino La Cacha', 'Nos hacían escuchar los gritos de los que eran torturados en la habitación de al lado. Era una forma de romper la resistencia psicológica antes de la sesión. Nunca voy a olvidar esos sonidos. El tiempo allí adentro no existía. No sabías si era de día o de noche.', '2026-03-12 13:22:02'),
(2, 'Testimonio de Graciela Lois — familiar de desaparecido', 'Mi marido fue secuestrado una madrugada de agosto de 1976. Golpearon la puerta, entraron encapuchados y se lo llevaron delante de nuestros hijos. Durante años busqué en todos los hospitales, en todas las morgues. Nunca supe qué fue de él.', '2026-03-12 13:22:02'),
(3, 'Testimonio de Carlos Lordkipanidse — sobreviviente de la ESMA', 'En la ESMA estábamos encadenados, con los ojos vendados permanentemente. Perdías la noción del tiempo. Cuando salí, no sabía si habían pasado semanas o meses. Era 1977. Afuera el mundo seguía igual, como si nada pasara.', '2026-03-12 13:22:02'),
(4, 'Testimonio de Estela de Carlotto — presidenta de Abuelas de Plaza de Mayo', 'Mi hija Laura fue secuestrada estando embarazada. Dio a luz en cautiverio. A ese nieto lo busqué durante 36 años. En 2014 lo encontré: es Ignacio Guido Montoya Carlotto. Pero hay más de 300 nietos que todavía no saben quiénes son.', '2026-03-12 13:22:02'),
(5, 'Testimonio de Víctor Basterra — sobreviviente de la ESMA', 'Me obligaron a trabajar en el laboratorio fotográfico de la ESMA. Así pude fotografiar en secreto los documentos y las caras de los represores. Esas fotos fueron prueba fundamental en el Juicio a las Juntas.', '2026-03-12 13:22:02');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `contactos`
--
ALTER TABLE `contactos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `eventos`
--
ALTER TABLE `eventos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `testimonios`
--
ALTER TABLE `testimonios`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `contactos`
--
ALTER TABLE `contactos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `eventos`
--
ALTER TABLE `eventos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `testimonios`
--
ALTER TABLE `testimonios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
