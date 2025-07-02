<?php
function isActive($url)
{
    return request()->is($url) ? 'active' : $url;
}



function numberToWordsWithDecimal($amount)
{
    $ones = [
        '', 'one', 'two', 'three', 'four', 'five', 'six',
        'seven', 'eight', 'nine', 'ten', 'eleven', 'twelve',
        'thirteen', 'fourteen', 'fifteen', 'sixteen',
        'seventeen', 'eighteen', 'nineteen'
    ];

    $tens = [
        '', '', 'twenty', 'thirty', 'forty', 'fifty',
        'sixty', 'seventy', 'eighty', 'ninety'
    ];

    $levels = [
        '', 'thousand', 'million', 'billion'
    ];

    $numberToWords = function ($num) use ($ones, $tens, $levels) {
        if ($num == 0) {
            return 'zero';
        }

        $words = '';
        $level = 0;

        while ($num > 0) {
            $chunk = $num % 1000;
            if ($chunk > 0) {
                $chunkWords = '';

                $hundreds = intdiv($chunk, 100);
                $remainder = $chunk % 100;

                if ($hundreds > 0) {
                    $chunkWords .= $ones[$hundreds] . ' hundred';
                    if ($remainder > 0) {
                        $chunkWords .= ' and ';
                    }
                }

                if ($remainder > 0) {
                    if ($remainder < 20) {
                        $chunkWords .= $ones[$remainder];
                    } else {
                        $chunkWords .= $tens[intdiv($remainder, 10)];
                        if ($remainder % 10 > 0) {
                            $chunkWords .= '-' . $ones[$remainder % 10];
                        }
                    }
                }

                $words = trim($chunkWords . ' ' . $levels[$level]) . ' ' . $words;
            }

            $num = intdiv($num, 1000);
            $level++;
        }

        return trim($words);
    };

    // Split amount into whole and decimal
    $whole = floor($amount);
    $decimal = round(($amount - $whole) * 100);

    $wordsResult = ucfirst($numberToWords($whole));

    if ($decimal > 0) {
        $wordsResult .= ' and ' . $numberToWords($decimal) . ' fils';
    }

    return $wordsResult . ' only'; // Ensure 'only' is only appended once
}
