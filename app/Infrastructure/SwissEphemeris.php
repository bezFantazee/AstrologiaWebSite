<?php
declare(strict_types=1);
namespace App\Infrastructure;

use App\Contracts\EphemerisInterface;
use Exception;
use DateTime;

final class SwissEphemeris implements EphemerisInterface{
    private string $swetestPath;
    private string $ephePath;

    public function __construct(
        string $swetestPath = '/usr/local/bin/swetest',
        string $ephePath = '/usr/local/ephe'
    ) {
        if (!file_exists($swetestPath)) {
            throw new Exception("sweatest не найден");
        }
        if (!is_dir($ephePath)) {
            throw new Exception("Папка ephemeris не найдена");
        }

        $this->swetestPath = $swetestPath;
        $this->ephePath = $ephePath;
    }

    // Расчет истинного серевного и южного узлов
    public function getTrueNode(
        int $year,
        int $month,
        int $day,
        int $hour,
        int $minute,
        float $timezoneOffset
    ): array {
        //Проверяем дату
         if (!checkdate($month, $day, $year)) {
            throw new Exception("Некорректная дата");
         }
        
         //Переводим в UTC(всемирное время) 
        $dt = new DateTime("$year-$month-$day $hour:$minute:00");
        $dt->modify(-$timezoneOffset . " hours");

        $dateString = $dt->format("j.n.Y");
        $timeString = $dt->format("H:i");

        //Формируем команду для swisseph
        $command = [
            $this->swetestPath,
            "-edir" . $this->ephePath,
            "-b" . $dateString,
            "-ut" . $timeString,
            "-p11",
            "-fpl",
            "-eswe",
            "-head"
        ];

        exec(implode(" ", array_map('escapeshellarg', $command)), $output, $returnVar);

        if($returnVar !== 0 || empty($output[0])) {
            throw new Exception("Ошибка расчета");
        }

        $parts = preg_split('/\s+/', trim($output[0]));
        $north = (float)$parts[1];
        $south = fmod($north + 180, 360);

        return [
            "north_degree" => round($north, 2),
            "north_sign" => $this->getSign($north),
            "south_degree" => round($south, 2),
            "south_sign" => $this->getSign($south),
        ];
    }

    private function getSign(float $longitude): string {
        $signs = [
            'Овен', 'Телец', 'Близнецы', 'Рак', 'Лев', 'Дева', 'Весы', 'Скорпион', 'Стрелец', 'Козерог', 'Водолей', 'Рыбы'
        ];

        return $signs[(int)floor($longitude / 30)];
    }
}
?>