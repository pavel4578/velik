-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Дек 05 2026 г., 11:19
-- Версия сервера: 5.7.39-log
-- Версия PHP: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `velosiped`
--

-- --------------------------------------------------------

--
-- Структура таблицы `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL,
  `login` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(150) NOT NULL,
  `tel` varchar(20) NOT NULL,
  `role` varchar(50) NOT NULL DEFAULT 'klient',
  `fio` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `user`
--

INSERT INTO `user` (`id_user`, `login`, `password`, `email`, `tel`, `role`, `fio`) VALUES
(1, 'admin', '111', 'admin@mail.ru', '+79991112233', 'menedzher', 'Петров Петр Петрович'),
(2, 'user1', '222', 'user@mail.ru', '+79994445566', 'klient', 'Иванов Иван Иванович');

-- --------------------------------------------------------

--
-- Структура таблицы `velosipedy`
--

CREATE TABLE `velosipedy` (
  `id_velosiped` int(11) NOT NULL,
  `nomer` varchar(50) NOT NULL,
  `foto` varchar(255) NOT NULL,
  `cena_chas` int(11) NOT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'svoboden'
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `velosipedy`
--

INSERT INTO `velosipedy` (`id_velosiped`, `nomer`, `foto`, `cena_chas`, `status`) VALUES
(1, 'VEL-001', 'img/1.jpg', 300, 'svoboden'),
(2, 'VEL-002', 'img/2.jpg', 450, 'svoboden'),
(3, 'VEL-003', 'img/3.jpg', 500, 'svoboden');

-- --------------------------------------------------------

--
-- Структура таблицы `zakazy`
--

CREATE TABLE `zakazy` (
  `id_zakaz` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_velosiped` int(11) NOT NULL,
  `data_zakaza` date NOT NULL,
  `kolichestvo_chasov` int(11) NOT NULL,
  `itogo_cena` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`);

--
-- Индексы таблицы `velosipedy`
--
ALTER TABLE `velosipedy`
  ADD PRIMARY KEY (`id_velosiped`);

--
-- Индексы таблицы `zakazy`
--
ALTER TABLE `zakazy`
  ADD PRIMARY KEY (`id_zakaz`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `id_velosiped` (`id_velosiped`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `velosipedy`
--
ALTER TABLE `velosipedy`
  MODIFY `id_velosiped` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `zakazy`
--
ALTER TABLE `zakazy`
  MODIFY `id_zakaz` int(11) NOT NULL AUTO_INCREMENT;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `zakazy`
--
ALTER TABLE `zakazy`
  ADD CONSTRAINT `zakazy_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `zakazy_ibfk_2` FOREIGN KEY (`id_velosiped`) REFERENCES `velosipedy` (`id_velosiped`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
