<?php

/**
 * JBZoo Toolbox - Csv-Blueprint.
 *
 * This file is part of the JBZoo Toolbox project.
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 *
 * @license    MIT
 * @copyright  Copyright (C) JBZoo.com, All rights reserved.
 * @see        https://github.com/JBZoo/Csv-Blueprint
 */

declare(strict_types=1);

namespace JBZoo\PHPUnit\Commands;

use JBZoo\PHPUnit\TestCase;
use JBZoo\PHPUnit\Tools;

use function JBZoo\PHPUnit\isContain;
use function JBZoo\PHPUnit\isSame;

final class CreateSchemaTest extends TestCase
{
    public function testWithoutHeader(): void
    {
        [$actual, $exitCode] = Tools::virtualExecution('create-schema', [
            'csv'          => './tests/fixtures/demo.csv',
            'header'       => 'no',
            'check-syntax' => null,
        ]);

        $expected = <<<'YAML'
            # Based on CSV "./tests/fixtures/demo.csv"
            name: 'Schema for demo.csv'
            description: |-
              CSV file ./tests/fixtures/demo.csv
              Suggested schema based on the first 10000 lines.
              Please REVIEW IT BEFORE using.
            filename_pattern: /demo\.csv$/
            csv:
              header: false
            columns:
              - example: Name
                rules:
                  not_empty: true
                  length_min: 4
                  length_max: 7
                  is_trimmed: true
                  is_capitalize: true
                  is_alnum: true
                  is_alpha: true
                aggregate_rules:
                  is_unique: true
                  count: 11
                  count_empty: 0
                  count_not_empty: 11
                  count_distinct: 11

              - example: City
                rules:
                  not_empty: true
                  length_min: 4
                  length_max: 9
                  is_trimmed: true
                  is_capitalize: true
                  is_alnum: true
                  is_alpha: true
                aggregate_rules:
                  count_empty: 0
                  count_not_empty: 11
                  count_distinct: 10

              - example: Float
                rules:
                  not_empty: true
                  length_min: 1
                  length_max: 8
                  is_trimmed: true
                  is_capitalize: true
                aggregate_rules:
                  is_unique: true
                  count_empty: 0
                  count_not_empty: 11
                  count_distinct: 11

              - example: Birthday
                rules:
                  not_empty: true
                  length_min: 8
                  length_max: 10
                  is_trimmed: true
                  is_capitalize: true
                aggregate_rules:
                  count_empty: 0
                  count_not_empty: 11
                  count_distinct: 10

              - example: 'Favorite color'
                rules:
                  not_empty: true
                  allow_values:
                    - 'Favorite color'
                    - blue
                    - green
                    - red
                  length_min: 3
                  length_max: 14
                  is_trimmed: true
                aggregate_rules:
                  count_empty: 0
                  count_not_empty: 11
                  count_distinct: 4

            YAML;

        isSame(self::maskAges($expected), self::maskAges($actual));
        isSame(0, $exitCode, $actual);

        \file_put_contents(PROJECT_ROOT . '/build/demo.schema.yml', $actual);

        [$actual, $exitCode] = Tools::virtualExecution('validate-csv', [
            'csv'    => './tests/fixtures/demo.csv',
            'schema' => PROJECT_ROOT . '/build/demo.schema.yml',
        ]);
        isContain('Pairs by pattern: 1', $actual);
        isSame(0, $exitCode, $actual);
    }

    public function testWithHeader(): void
    {
        [$actual, $exitCode] = Tools::virtualExecution('create-schema', [
            'csv'          => './tests/fixtures/demo.csv',
            'header'       => 'true',
            'check-syntax' => null,
        ]);

        $expected = <<<'YAML'
            # Based on CSV "./tests/fixtures/demo.csv"
            name: 'Schema for demo.csv'
            description: |-
              CSV file ./tests/fixtures/demo.csv
              Suggested schema based on the first 10000 lines.
              Please REVIEW IT BEFORE using.
            filename_pattern: /demo\.csv$/
            columns:
              - name: Name
                example: Clyde
                rules:
                  not_empty: true
                  length_min: 4
                  length_max: 7
                  is_trimmed: true
                  is_capitalize: true
                  is_alnum: true
                  is_alpha: true
                aggregate_rules:
                  is_unique: true
                  count: 10
                  count_empty: 0
                  count_not_empty: 10
                  count_distinct: 10

              - name: City
                example: Rivsikgo
                rules:
                  not_empty: true
                  length_min: 6
                  length_max: 9
                  is_trimmed: true
                  is_capitalize: true
                  is_alnum: true
                  is_alpha: true
                aggregate_rules:
                  count_empty: 0
                  count_not_empty: 10
                  count_distinct: 9

              - name: Float
                example: '4825.185'
                rules:
                  not_empty: true
                  is_trimmed: true
                  is_float: true
                  num_min: -200.1
                  num_max: 4825.185
                  precision_min: 0
                  precision_max: 4
                aggregate_rules:
                  is_unique: true
                  sum: 4691.323500000001
                  average: 469.13235000000014
                  count_empty: 0
                  count_not_empty: 10
                  count_distinct: 10
                  count_positive: 7
                  count_negative: 2
                  count_zero: 1
                  count_even: 6
                  count_odd: 4
                  count_prime: 1
                  median: 2.24875
                  contraharmonic_mean: 4982.951957860711
                  root_mean_square: 1528.9421054861093
                  trimean: 19.624375
                  cubic_mean: 2239.5775672671416
                  percentile:
                    - 95.0
                    - 2709.4897499999947
                  midhinge: 37.0
                  mean_abs_dev: 871.2105300000001
                  median_abs_dev: 55.75125
                  population_variance: 2117578.8001117758
                  sample_variance: 2352865.3334575286
                  stddev: 1533.9052556978636
                  stddev_pop: 1455.190296872466
                  coef_of_var: 3.2696642124506297
                  interquartile_mean: 20.083083333333335

              - name: Birthday
                example: '2000-01-01'
                rules:
                  not_empty: true
                  length: 10
                  is_trimmed: true
                  is_date: true
                  date_min: '1955-05-14'
                  date_max: '2010-07-20'
                  date_format: Y-m-d
                  date_age_min: 15
                  date_age_max: 70
                  is_slug: true
                aggregate_rules:
                  count_empty: 0
                  count_not_empty: 10
                  count_distinct: 9

              - name: 'Favorite color'
                example: green
                rules:
                  not_empty: true
                  allow_values:
                    - blue
                    - green
                    - red
                  length_min: 3
                  length_max: 5
                  is_trimmed: true
                  is_lowercase: true
                  is_slug: true
                  is_public_domain_suffix: true
                  is_alnum: true
                  is_alpha: true
                aggregate_rules:
                  count_empty: 0
                  count_not_empty: 10
                  count_distinct: 3

            YAML;

        isSame(self::maskAges($expected), self::maskAges($actual));
        isSame(0, $exitCode, $actual);

        \file_put_contents(PROJECT_ROOT . '/build/demo.schema.yml', $actual);

        [$actual, $exitCode] = Tools::virtualExecution('validate-csv', [
            'csv'    => './tests/fixtures/demo.csv',
            'schema' => PROJECT_ROOT . '/build/demo.schema.yml',
        ]);
        isContain('Pairs by pattern: 1', $actual);
        isSame(0, $exitCode, $actual);
    }

    public function testWithHeaderComplex(): void
    {
        [$actual, $exitCode] = Tools::virtualExecution('create-schema', [
            'csv'          => './tests/fixtures/complex_header.csv',
            'header'       => 'true',
            'check-syntax' => null,
        ]);

        $expected = <<<'YAML'
            # Based on CSV "./tests/fixtures/complex_header.csv"
            name: 'Schema for complex_header.csv'
            description: |-
              CSV file ./tests/fixtures/complex_header.csv
              Suggested schema based on the first 10000 lines.
              Please REVIEW IT BEFORE using.
            filename_pattern: /complex_header\.csv$/
            columns:
              - name: seq
                example: '1'
                rules:
                  not_empty: true
                  is_trimmed: true
                  is_int: true
                  num_min: 1
                  num_max: 100
                  is_angle: true
                  is_longitude: true
                aggregate_rules:
                  is_unique: true
                  sorted:
                    - asc
                    - numeric
                  sum: 5050.0
                  average: 50.5
                  count: 100
                  count_empty: 0
                  count_not_empty: 100
                  count_distinct: 100
                  count_positive: 100
                  count_negative: 0
                  count_zero: 0
                  count_even: 50
                  count_odd: 50
                  count_prime: 25
                  median: 50.5
                  harmonic_mean: 19.277563597396004
                  geometric_mean: 37.992689344834325
                  contraharmonic_mean: 67.0
                  root_mean_square: 58.16786054171152
                  trimean: 50.5
                  cubic_mean: 63.41532931479238
                  percentile:
                    - 95.0
                    - 95.05
                  midhinge: 50.5
                  mean_abs_dev: 25.0
                  median_abs_dev: 25.0
                  population_variance: 833.25
                  sample_variance: 841.6666666666666
                  stddev: 29.011491975882016
                  stddev_pop: 28.86607004772212
                  coef_of_var: 0.574484989621426
                  interquartile_mean: 50.5

              - name: bool
                example: 'true'
                rules:
                  not_empty: true
                  allow_values:
                    - 'False'
                    - 'True'
                    - 'false'
                    - 'true'
                  length_min: 4
                  length_max: 5
                  is_trimmed: true
                  is_bool: true
                  is_alnum: true
                  is_alpha: true
                aggregate_rules:
                  count_empty: 0
                  count_not_empty: 100
                  count_distinct: 4

              - name: yn
                example: 'N'
                rules:
                  not_empty: true
                  allow_values:
                    - 'N'
                    - 'Y'
                  length: 1
                  is_trimmed: true
                  is_uppercase: true
                  is_consonant: true
                  is_alnum: true
                  is_alpha: true
                aggregate_rules:
                  count_empty: 0
                  count_not_empty: 100
                  count_distinct: 2

              - name: integer
                example: '577928'
                rules:
                  not_empty: false
                  is_trimmed: true
                  is_int: true
                  num_min: -970498
                  num_max: 970879
                aggregate_rules:
                  is_unique: true
                  sum: 6403233.0
                  average: 64679.121212121216
                  count_empty: 1
                  count_not_empty: 99
                  count_distinct: 100
                  count_positive: 58
                  count_negative: 41
                  count_zero: 0
                  count_even: 56
                  count_odd: 43
                  count_prime: 1
                  median: 105147.0
                  contraharmonic_mean: 5340353.151569996
                  root_mean_square: 587715.363765428
                  trimean: 71988.0
                  cubic_mean: 315109.5564378725
                  percentile:
                    - 95.0
                    - 950071.3999999999
                  midhinge: 38829.0
                  mean_abs_dev: 504394.33486378944
                  median_abs_dev: 518306.0
                  population_variance: 341225960085.157
                  sample_variance: 344707857637.0463
                  stddev: 587118.2654602446
                  stddev_pop: 584145.4956474089
                  coef_of_var: 9.077400163411859
                  interquartile_mean: 97757.41176470589

              - name: float
                example: '-308500353777.664'
                rules:
                  not_empty: true
                  is_trimmed: true
                  is_float: true
                  num_min: -896172733707.0592
                  num_max: 863717712252.1088
                  precision_min: 0
                  precision_max: 4
                aggregate_rules:
                  is_unique: true
                  sum: 3635608941913.699
                  average: 36356089419.13699
                  count_empty: 0
                  count_not_empty: 100
                  count_distinct: 100
                  count_positive: 56
                  count_negative: 44
                  count_zero: 0
                  count_even: 47
                  count_odd: 53
                  count_prime: 2
                  median: 101899613451.0592
                  contraharmonic_mean: 7566837074160.226
                  root_mean_square: 524500338692.17865
                  trimean: 64806172753.92
                  cubic_mean: 240360046201.43494
                  percentile:
                    - 95.0
                    - 820969990730.5471
                  midhinge: 27712732056.780792
                  mean_abs_dev: 454713809094.3748
                  median_abs_dev: 459609185294.7456
                  population_variance: 2.7377884005035782E+23
                  sample_variance: 2.765442828791493E+23
                  stddev: 525874778706.06165
                  stddev_pop: 523238798303.7552
                  coef_of_var: 14.464558402952257
                  interquartile_mean: 58474577243.668465

              - name: name/first
                example: Emma
                rules:
                  not_empty: true
                  length_min: 3
                  length_max: 9
                  is_trimmed: true
                  is_capitalize: true
                  is_alnum: true
                  is_alpha: true
                aggregate_rules:
                  count_empty: 0
                  count_not_empty: 100
                  count_distinct: 91

              - name: date
                example: 2042/11/18
                rules:
                  not_empty: true
                  length: 10
                  is_trimmed: true
                  is_date: true
                  date_min: '2024-03-04'
                  date_max: '2124-05-22'
                  date_format: Y/m/d
                  date_age_min: 0
                  date_age_max: 98
                aggregate_rules:
                  is_unique: true
                  count_empty: 0
                  count_not_empty: 100
                  count_distinct: 100

              - name: gender
                example: Female
                rules:
                  not_empty: true
                  allow_values:
                    - Female
                    - Male
                  length_min: 4
                  length_max: 6
                  is_trimmed: true
                  is_capitalize: true
                  is_alnum: true
                  is_alpha: true
                aggregate_rules:
                  count_empty: 0
                  count_not_empty: 100
                  count_distinct: 2

              - name: email
                example: naduka@jamci.kw
                rules:
                  not_empty: true
                  length_min: 8
                  length_max: 20
                  is_trimmed: true
                  is_lowercase: true
                  is_email: true
                aggregate_rules:
                  is_unique: true
                  count_empty: 0
                  count_not_empty: 100
                  count_distinct: 100

              - name: guid
                example: 2feb87a1-a0c2-57f7-82d3-a5eec01cea41
                rules:
                  not_empty: true
                  is_lowercase: true
                  is_uuid: true
                aggregate_rules:
                  is_unique: true
                  count_empty: 0
                  count_not_empty: 100
                  count_distinct: 100

              - name: latitude
                example: '-27.94845'
                rules:
                  not_empty: true
                  is_trimmed: true
                  is_float: true
                  num_min: -89.5128
                  num_max: 89.88597
                  precision_min: 3
                  precision_max: 5
                  is_latitude: true
                aggregate_rules:
                  is_unique: true
                  sum: -1284.9367000000004
                  average: -12.849367000000004
                  count_empty: 0
                  count_not_empty: 100
                  count_distinct: 100
                  count_positive: 40
                  count_negative: 60
                  count_zero: 0
                  count_even: 45
                  count_odd: 55
                  count_prime: 11
                  median: -27.951455000000003
                  contraharmonic_mean: -232.80230006199568
                  root_mean_square: 54.69334687090109
                  trimean: -18.876353750000003
                  percentile:
                    - 95.0
                    - 71.4956695
                  midhinge: -9.801252500000004
                  mean_abs_dev: 46.68794256
                  median_abs_dev: 43.07734
                  population_variance: 2826.2559596400197
                  sample_variance: 2854.803999636383
                  stddev: 53.43036589465192
                  stddev_pop: 53.16254282518867
                  coef_of_var: -4.1582099643236825
                  interquartile_mean: -17.885741800000005

              - name: longitude
                example: '-143.16108'
                rules:
                  not_empty: true
                  is_trimmed: true
                  is_float: true
                  num_min: -178.20241
                  num_max: 168.90054
                  precision_min: 3
                  precision_max: 5
                  is_longitude: true
                aggregate_rules:
                  is_unique: true
                  sum: 0.9703400000000784
                  average: 0.009703400000000783
                  count_empty: 0
                  count_not_empty: 100
                  count_distinct: 100
                  count_positive: 52
                  count_negative: 48
                  count_zero: 0
                  count_even: 50
                  count_odd: 50
                  count_prime: 11
                  median: 7.67539
                  contraharmonic_mean: 1118310.8938199896
                  root_mean_square: 104.17013932549847
                  trimean: 1.6587862500000021
                  percentile:
                    - 95.0
                    - 147.490272
                  midhinge: -4.357817499999996
                  mean_abs_dev: 92.41612626400003
                  median_abs_dev: 91.86574
                  population_variance: 10851.41783293779
                  sample_variance: 10961.028114078576
                  stddev: 104.69492878873635
                  stddev_pop: 104.17013887356487
                  coef_of_var: 10789.509737692757
                  interquartile_mean: 3.519376000000002

              - name: sentence
                example: 'En afu emoharhin itu me rectoge gacoseh tob taug raf tet oh hettulob gom tafba no loka.'
                rules:
                  not_empty: true
                  length_min: 7
                  length_max: 113
                  is_capitalize: true
                  is_sentence: true
                  word_count_min: 1
                  word_count_max: 18
                aggregate_rules:
                  is_unique: true
                  count_empty: 0
                  count_not_empty: 100
                  count_distinct: 100

              - name: empty_string
                rules:
                  exact_value: ''
                aggregate_rules:
                  count_empty: 100
                  count_not_empty: 0
                  count_distinct: 1

            YAML;

        isSame(self::maskAges($expected), self::maskAges($actual));
        isSame(0, $exitCode, $actual);

        \file_put_contents(PROJECT_ROOT . '/build/demo.schema.yml', $actual);

        [$actual, $exitCode] = Tools::virtualExecution('validate-csv', [
            'csv'    => './tests/fixtures/complex_header.csv',
            'schema' => PROJECT_ROOT . '/build/demo.schema.yml',
        ]);
        isContain('Pairs by pattern: 1', $actual);
        isSame(0, $exitCode, $actual);
    }

    public function testBigComplex(): void
    {
        [$actual, $exitCode] = Tools::virtualExecution('create-schema', [
            'csv'          => './tests/fixtures/big_header.csv',
            'header'       => 'true',
            'check-syntax' => null,
        ]);

        $expected = <<<'YAML'
            # Based on CSV "./tests/fixtures/big_header.csv"
            name: 'Schema for big_header.csv'
            description: |-
              CSV file ./tests/fixtures/big_header.csv
              Suggested schema based on the first 10000 lines.
              Please REVIEW IT BEFORE using.
            filename_pattern: /big_header\.csv$/
            columns:
              - name: age
                example: '19'
                rules:
                  not_empty: true
                  length: 2
                  is_trimmed: true
                  is_int: true
                  num_min: 19
                  num_max: 65
                  is_angle: true
                  is_latitude: true
                aggregate_rules:
                  is_unique: true
                  sum: 351.0
                  average: 39.0
                  count: 9
                  count_empty: 0
                  count_not_empty: 9
                  count_distinct: 9
                  count_positive: 9
                  count_negative: 0
                  count_zero: 0
                  count_even: 2
                  count_odd: 7
                  count_prime: 3
                  median: 37.0
                  harmonic_mean: 33.46222551145093
                  geometric_mean: 36.20199471236072
                  contraharmonic_mean: 44.464387464387464
                  root_mean_square: 41.64265975068248
                  trimean: 38.25
                  cubic_mean: 44.006254850005675
                  percentile:
                    - 95.0
                    - 61.0
                  midhinge: 39.5
                  mean_abs_dev: 12.222222222222221
                  median_abs_dev: 14.0
                  population_variance: 213.11111111111111
                  sample_variance: 239.75
                  stddev: 15.483862567202022
                  stddev_pop: 14.598325626972127
                  coef_of_var: 0.39702211710774415
                  interquartile_mean: 38.2

              - name: alpha
                example: EPZYEIbgkOIilbOlTLiT
                rules:
                  not_empty: true
                  length_min: 9
                  length_max: 20
                  is_trimmed: true
                  is_alnum: true
                  is_alpha: true
                aggregate_rules:
                  is_unique: true
                  count_empty: 0
                  count_not_empty: 9
                  count_distinct: 9

              - name: alpha(5)
                example: AyXUN
                rules:
                  not_empty: true
                  length: 5
                  is_trimmed: true
                  is_alnum: true
                  is_alpha: true
                aggregate_rules:
                  is_unique: true
                  count_empty: 0
                  count_not_empty: 9
                  count_distinct: 9

              - name: birthday
                example: 10/4/1994
                rules:
                  not_empty: true
                  length_min: 8
                  length_max: 10
                  is_trimmed: true
                  is_date: true
                  date_min: '1975-03-13'
                  date_max: '2005-11-12'
                  date_age_min: 19
                  date_age_max: 50
                aggregate_rules:
                  is_unique: true
                  count_empty: 0
                  count_not_empty: 9
                  count_distinct: 9

              - name: bool
                example: 'false'
                rules:
                  not_empty: true
                  allow_values:
                    - 'false'
                    - 'true'
                  length_min: 4
                  length_max: 5
                  is_trimmed: true
                  is_lowercase: true
                  is_bool: true
                  is_slug: true
                  is_alnum: true
                  is_alpha: true
                aggregate_rules:
                  count_empty: 0
                  count_not_empty: 9
                  count_distinct: 2

              - name: char
                example: M
                rules:
                  not_empty: true
                  length: 1
                  is_trimmed: true
                aggregate_rules:
                  is_unique: true
                  count_empty: 0
                  count_not_empty: 9
                  count_distinct: 9

              - name: city
                example: Luheez
                rules:
                  not_empty: true
                  length_min: 6
                  length_max: 9
                  is_trimmed: true
                  is_capitalize: true
                  is_alnum: true
                  is_alpha: true
                aggregate_rules:
                  is_unique: true
                  count_empty: 0
                  count_not_empty: 9
                  count_distinct: 9

              - name: ccnumber
                example: '6378806183401521'
                rules:
                  not_empty: true
                  length: 16
                  is_trimmed: true
                  is_int: true
                  num_min: 3528050390503177
                  num_max: 6378806183401521
                  is_luhn: true
                  hash: fnv164
                aggregate_rules:
                  is_unique: true
                  sum: 47851093199548740.0
                  average: 5316788133283193.0
                  count_empty: 0
                  count_not_empty: 9
                  count_distinct: 9
                  count_positive: 9
                  count_negative: 0
                  count_zero: 0
                  count_even: 3
                  count_odd: 6
                  count_prime: 0
                  median: 5610340710072654.0
                  harmonic_mean: 5109762175261609.0
                  geometric_mean: 5217485201590668.0
                  contraharmonic_mean: 5497070132393882.0
                  root_mean_square: 5406177692948805.0
                  trimean: 5482533685770969.0
                  cubic_mean: 5485307501801621.0
                  percentile:
                    - 95.0
                    - 6325697241671181.0
                  midhinge: 5354726661469284.0
                  mean_abs_dev: 868082830807488.4
                  median_abs_dev: 706845562422193.0
                  population_variance: 9.585211935162731E+29
                  sample_variance: 1.0783363427058072E+30
                  stddev: 1038429748565499.9
                  stddev_pop: 979040955995342.0
                  coef_of_var: 0.19531147800772994
                  interquartile_mean: 5534430867026821.0

              - name: date
                example: 09/06/1970
                rules:
                  not_empty: true
                  length: 10
                  is_trimmed: true
                  is_date: true
                  date_min: '1907-02-13'
                  date_max: '2046-08-21'
                  date_format: m/d/Y
                  date_age_min: 8
                  date_age_max: 118
                aggregate_rules:
                  is_unique: true
                  count_empty: 0
                  count_not_empty: 9
                  count_distinct: 9

              - name: date(2)
                example: 21/09/2040
                rules:
                  not_empty: true
                  length: 10
                  is_trimmed: true
                aggregate_rules:
                  is_unique: true
                  count_empty: 0
                  count_not_empty: 9
                  count_distinct: 9

              - name: date(3)
                example: 2055/04/15
                rules:
                  not_empty: true
                  length: 10
                  is_trimmed: true
                  is_date: true
                  date_min: '2044-07-23'
                  date_max: '2114-03-25'
                  date_format: Y/m/d
                  date_age_min: 18
                  date_age_max: 88
                aggregate_rules:
                  is_unique: true
                  count_empty: 0
                  count_not_empty: 9
                  count_distinct: 9

              - name: date(4)
                example: '20940316'
                rules:
                  not_empty: true
                  length: 8
                  is_trimmed: true
                  is_int: true
                  num_min: 20400529
                  num_max: 21210323
                  is_date: true
                  date_min: '2040-05-29'
                  date_max: '2121-03-23'
                  date_format: Ymd
                  date_age_min: 14
                  date_age_max: 95
                  postal_code: BR
                  hash: crc32
                aggregate_rules:
                  is_unique: true
                  sum: 186866343.0
                  average: 20762927.0
                  count_empty: 0
                  count_not_empty: 9
                  count_distinct: 9
                  count_positive: 9
                  count_negative: 0
                  count_zero: 0
                  count_even: 4
                  count_odd: 5
                  count_prime: 0
                  median: 20861005.0
                  harmonic_mean: 20759968.815940693
                  geometric_mean: 20761447.424544994
                  contraharmonic_mean: 20765887.993467163
                  root_mean_square: 20764407.443954073
                  trimean: 20790797.5
                  cubic_mean: 20765888.6582252
                  percentile:
                    - 95.0
                    - 21102320.2
                  midhinge: 20720590.0
                  mean_abs_dev: 217562.44444444444
                  median_abs_dev: 229997.0
                  population_variance: 61478891206.22222
                  sample_variance: 69163752607.0
                  stddev: 262990.0237784696
                  stddev_pop: 247949.37226422297
                  coef_of_var: 0.012666327044277986
                  interquartile_mean: 20774949.2

              - name: digit
                example: '6757447'
                rules:
                  not_empty: true
                  is_trimmed: true
                  is_int: true
                  num_min: 97008
                  num_max: 9606682456230854
                aggregate_rules:
                  is_unique: true
                  sum: 11574563890340428.0
                  average: 1286062654482269.8
                  count_empty: 0
                  count_not_empty: 9
                  count_distinct: 9
                  count_positive: 9
                  count_negative: 0
                  count_zero: 0
                  count_even: 5
                  count_odd: 4
                  count_prime: 0
                  median: 29324792.0
                  harmonic_mean: 751106.7458938714
                  geometric_mean: 1690917368.0454924
                  contraharmonic_mean: 8307004455782352.0
                  root_mean_square: 3268536094522973.5
                  trimean: 245985184630285.12
                  cubic_mean: 4631550347915265.0
                  percentile:
                    - 95.0
                    - 6550047460808846.0
                  midhinge: 491970339935778.25
                  mean_abs_dev: 1999922692209367.8
                  median_abs_dev: 28473547.0
                  population_variance: 9.029371049945512E+30
                  sample_variance: 1.01580424311887E+31
                  stddev: 3187168403330564.5
                  stddev_pop: 3004891187704725.0
                  coef_of_var: 2.47823727111773
                  interquartile_mean: 557293097095.8

              - name: digit(5)
                example: '28871'
                rules:
                  not_empty: true
                  length: 5
                  is_trimmed: true
                  is_int: true
                  num_min: 7570
                  num_max: 72685
                aggregate_rules:
                  is_unique: true
                  sum: 292325.0
                  average: 32480.555555555555
                  count_empty: 0
                  count_not_empty: 9
                  count_distinct: 9
                  count_positive: 9
                  count_negative: 0
                  count_zero: 0
                  count_even: 6
                  count_odd: 3
                  count_prime: 1
                  median: 28871.0
                  harmonic_mean: 19080.515562921828
                  geometric_mean: 25302.751943673302
                  contraharmonic_mean: 46309.85428889079
                  root_mean_square: 38783.627924679764
                  trimean: 30735.0
                  cubic_mean: 43727.001837068776
                  percentile:
                    - 95.0
                    - 66573.4
                  midhinge: 32599.0
                  mean_abs_dev: 17934.962962962964
                  median_abs_dev: 19187.0
                  population_variance: 449183305.8024691
                  sample_variance: 505331219.02777773
                  stddev: 22479.573372904073
                  stddev_pop: 21193.94502688136
                  coef_of_var: 0.6920932535915049
                  interquartile_mean: 29175.2

              - name: dollar
                example: $6162.12
                rules:
                  not_empty: true
                  length: 8
                  is_trimmed: true
                aggregate_rules:
                  is_unique: true
                  count_empty: 0
                  count_not_empty: 9
                  count_distinct: 9

              - name: domain
                example: jubup.mv
                rules:
                  not_empty: true
                  length_min: 5
                  length_max: 11
                  is_trimmed: true
                  is_lowercase: true
                aggregate_rules:
                  is_unique: true
                  count_empty: 0
                  count_not_empty: 9
                  count_distinct: 9

              - name: email
                example: ca@bi.sh
                rules:
                  not_empty: true
                  length_min: 8
                  length_max: 17
                  is_trimmed: true
                  is_lowercase: true
                  is_email: true
                aggregate_rules:
                  is_unique: true
                  count_empty: 0
                  count_not_empty: 9
                  count_distinct: 9

              - name: first
                example: Clifford
                rules:
                  not_empty: true
                  length_min: 5
                  length_max: 8
                  is_trimmed: true
                  is_capitalize: true
                  is_alnum: true
                  is_alpha: true
                aggregate_rules:
                  is_unique: true
                  count_empty: 0
                  count_not_empty: 9
                  count_distinct: 9

              - name: float
                example: '-188143105579.4176'
                rules:
                  not_empty: true
                  is_trimmed: true
                  is_float: true
                  num_min: -737957234553.65
                  num_max: 717109701954.76
                  precision_min: 1
                  precision_max: 4
                aggregate_rules:
                  is_unique: true
                  sum: -2501755164164.0996
                  average: -277972796018.2333
                  count_empty: 0
                  count_not_empty: 9
                  count_distinct: 9
                  count_positive: 2
                  count_negative: 7
                  count_zero: 0
                  count_even: 5
                  count_odd: 4
                  count_prime: 0
                  median: -387096037346.5088
                  contraharmonic_mean: -958859420983.8942
                  root_mean_square: 516272054482.24414
                  trimean: -373661706433.3312
                  percentile:
                    - 95.0
                    - 451166864953.8324
                  midhinge: -360227375520.15356
                  mean_abs_dev: 344129861871.52936
                  median_abs_dev: 242570025867.67358
                  population_variance: 1.8926795891312306E+23
                  sample_variance: 2.1292645377726343E+23
                  stddev: 461439545094.7648
                  stddev_pop: 435049375258.85846
                  coef_of_var: -1.6600169214562177
                  interquartile_mean: -361059143898.8902

              - name: gender
                example: Male
                rules:
                  not_empty: true
                  allow_values:
                    - Female
                    - Male
                  length_min: 4
                  length_max: 6
                  is_trimmed: true
                  is_capitalize: true
                  is_alnum: true
                  is_alpha: true
                aggregate_rules:
                  count_empty: 0
                  count_not_empty: 9
                  count_distinct: 2

              - name: guid
                example: f3b79bb7-fc3c-5312-904b-284ce93e943e
                rules:
                  not_empty: true
                  is_lowercase: true
                  is_uuid: true
                aggregate_rules:
                  is_unique: true
                  count_empty: 0
                  count_not_empty: 9
                  count_distinct: 9

              - name: integer
                example: '-489624'
                rules:
                  not_empty: true
                  is_trimmed: true
                  is_int: true
                  num_min: -735829
                  num_max: 951555
                aggregate_rules:
                  is_unique: true
                  sum: -1344247.0
                  average: -149360.77777777778
                  count_empty: 0
                  count_not_empty: 9
                  count_distinct: 9
                  count_positive: 3
                  count_negative: 6
                  count_zero: 0
                  count_even: 4
                  count_odd: 5
                  count_prime: 0
                  median: -489624.0
                  contraharmonic_mean: -2810514.2669620984
                  root_mean_square: 647904.7745378945
                  trimean: -265329.5
                  cubic_mean: 150696.17500519252
                  percentile:
                    - 95.0
                    - 881943.7999999999
                  midhinge: -41035.0
                  mean_abs_dev: 568931.4074074074
                  median_abs_dev: 223258.0
                  population_variance: 397471954930.61725
                  sample_variance: 447155949296.9444
                  stddev: 668697.2029976979
                  stddev_pop: 630453.769066866
                  coef_of_var: -4.477060262719039
                  interquartile_mean: -324923.6

              - name: last
                example: Jennings
                rules:
                  not_empty: true
                  length_min: 4
                  length_max: 8
                  is_trimmed: true
                  is_capitalize: true
                  is_alnum: true
                  is_alpha: true
                aggregate_rules:
                  is_unique: true
                  count_empty: 0
                  count_not_empty: 9
                  count_distinct: 9

              - name: latitude
                example: '-65.42206'
                rules:
                  not_empty: true
                  is_trimmed: true
                  is_float: true
                  num_min: -65.42206
                  num_max: 62.54775
                  precision: 5
                  is_latitude: true
                aggregate_rules:
                  is_unique: true
                  sum: -179.96029999999996
                  average: -19.995588888888886
                  count_empty: 0
                  count_not_empty: 9
                  count_distinct: 9
                  count_positive: 3
                  count_negative: 6
                  count_zero: 0
                  count_even: 5
                  count_odd: 4
                  count_prime: 2
                  median: -46.06264
                  contraharmonic_mean: -129.79496537451877
                  root_mean_square: 50.944349710997834
                  trimean: -28.2017425
                  percentile:
                    - 95.0
                    - 61.384794
                  midhinge: -10.340845
                  mean_abs_dev: 41.209870370370375
                  median_abs_dev: 8.208010000000002
                  population_variance: 2195.5031924629875
                  sample_variance: 2469.941091520861
                  stddev: 49.69850190419084
                  stddev_pop: 46.85619694835452
                  coef_of_var: -2.485473280149664
                  interquartile_mean: -36.49114

              - name: longitude
                example: '94.97258'
                rules:
                  not_empty: true
                  is_trimmed: true
                  is_float: true
                  num_min: -98.92791
                  num_max: 132.59665
                  precision_min: 4
                  precision_max: 5
                  is_longitude: true
                aggregate_rules:
                  is_unique: true
                  sum: 508.54174
                  average: 56.50463777777778
                  count_empty: 0
                  count_not_empty: 9
                  count_distinct: 9
                  count_positive: 7
                  count_negative: 2
                  count_zero: 0
                  count_even: 6
                  count_odd: 3
                  count_prime: 0
                  median: 95.86442
                  contraharmonic_mean: 182.74070763347527
                  root_mean_square: 101.61543924071928
                  trimean: 69.0410525
                  cubic_mean: 94.19845610684484
                  percentile:
                    - 95.0
                    - 127.17074600000001
                  midhinge: 42.217685
                  mean_abs_dev: 74.86926962962963
                  median_abs_dev: 23.16747000000001
                  population_variance: 7132.923401686439
                  sample_variance: 8024.538826897244
                  stddev: 89.57979028161009
                  stddev_pop: 84.45663622052703
                  coef_of_var: 1.5853528808362727
                  interquartile_mean: 86.477182

              - name: mi
                example: L
                rules:
                  not_empty: true
                  length: 1
                  is_trimmed: true
                  is_uppercase: true
                  is_alnum: true
                  is_alpha: true
                aggregate_rules:
                  is_unique: true
                  count_empty: 0
                  count_not_empty: 9
                  count_distinct: 9

              - name: name
                example: 'Birdie Dean'
                rules:
                  not_empty: true
                  length_min: 10
                  length_max: 16
                  is_trimmed: true
                  is_capitalize: true
                  is_sentence: true
                  word_count: 2
                aggregate_rules:
                  is_unique: true
                  count_empty: 0
                  count_not_empty: 9
                  count_distinct: 9

              - name: natural
                example: '6141664873676800'
                rules:
                  not_empty: true
                  is_trimmed: true
                  is_int: true
                  num_min: 262241641299968
                  num_max: 9003754122641408
                  is_even: true
                aggregate_rules:
                  is_unique: true
                  sum: 42428840636579840.0
                  average: 4714315626286649.0
                  count_empty: 0
                  count_not_empty: 9
                  count_distinct: 9
                  count_positive: 9
                  count_negative: 0
                  count_zero: 0
                  count_even: 9
                  count_odd: 0
                  count_prime: 0
                  median: 4461859786719232.0
                  harmonic_mean: 1393707847424211.2
                  geometric_mean: 3166775972897324.0
                  contraharmonic_mean: 6472305076490313.0
                  root_mean_square: 5523811090197843.0
                  trimean: 4502017873543168.0
                  cubic_mean: 6018592225417645.0
                  percentile:
                    - 95.0
                    - 8513416324133683.0
                  midhinge: 4542175960367104.0
                  mean_abs_dev: 2451046040014797.5
                  median_abs_dev: 2501781275803648.0
                  population_variance: 8.287717135942211E+30
                  sample_variance: 9.323681777934987E+30
                  stddev: 3053470448184326.0
                  stddev_pop: 2878839546751817.5
                  coef_of_var: 0.6477017429970996
                  interquartile_mean: 4919173059077734.0

              - name: natural(5)
                example: '5'
                rules:
                  not_empty: true
                  allow_values:
                    - '0'
                    - '1'
                    - '2'
                    - '3'
                    - '5'
                  length: 1
                  is_trimmed: true
                  is_int: true
                  num_min: 0
                  num_max: 5
                  is_angle: true
                  is_latitude: true
                aggregate_rules:
                  sum: 23.0
                  average: 2.5555555555555554
                  count_empty: 0
                  count_not_empty: 9
                  count_distinct: 5
                  count_positive: 7
                  count_negative: 0
                  count_zero: 2
                  count_even: 4
                  count_odd: 5
                  count_prime: 6
                  median: 2.0
                  geometric_mean: 0.0
                  contraharmonic_mean: 4.043478260869565
                  root_mean_square: 3.2145502536643185
                  trimean: 2.375
                  cubic_mean: 3.5974146961893165
                  percentile:
                    - 95.0
                    - 5.0
                  midhinge: 2.75
                  mean_abs_dev: 1.728395061728395
                  median_abs_dev: 2.0
                  population_variance: 3.802469135802469
                  sample_variance: 4.277777777777778
                  stddev: 2.068278940998476
                  stddev_pop: 1.9499920860871383
                  coef_of_var: 0.8093265421298385
                  interquartile_mean: 2.6

              - name: paragraph
                example: 'Uz rahiluz hac sed awnop jimsufo pebob kebu jobon rac igowe icoseta heiz cawsidkiv rabod bak rohihaz. Bupinda wiz jiebavih jowomi linek hibetpok wopi fobagte ro dimsogow fusil jiilo badma saci tifi somvumdu tidudot ibueb. Da podu ijme uto ucobera nuw ecufagam mujuun bic vim mi jo dip ranuzi favib mo gu mipoh.'
                rules:
                  not_empty: true
                  length_min: 274
                  length_max: 676
                  is_trimmed: true
                  is_capitalize: true
                  is_sentence: true
                  word_count_min: 48
                  word_count_max: 112
                aggregate_rules:
                  is_unique: true
                  count_empty: 0
                  count_not_empty: 9
                  count_distinct: 9

              - name: phone
                example: '(214) 682-4113'
                rules:
                  not_empty: true
                  length: 14
                  is_trimmed: true
                aggregate_rules:
                  is_unique: true
                  count_empty: 0
                  count_not_empty: 9
                  count_distinct: 9

              - name: pick(RED|BLUE|YELLOW|GREEN|WHITE)
                example: WHITE
                rules:
                  not_empty: true
                  allow_values:
                    - BLUE
                    - GREEN
                    - RED
                    - WHITE
                    - YELLOW
                  length_min: 3
                  length_max: 6
                  is_trimmed: true
                  is_uppercase: true
                  is_alnum: true
                  is_alpha: true
                aggregate_rules:
                  count_empty: 0
                  count_not_empty: 9
                  count_distinct: 5

              - name: postal
                example: 'A5O 6P5'
                rules:
                  not_empty: true
                  length: 7
                  is_trimmed: true
                  is_uppercase: true
                  is_sentence: true
                  word_count: 3
                aggregate_rules:
                  is_unique: true
                  count_empty: 0
                  count_not_empty: 9
                  count_distinct: 9

              - name: province
                example: AB
                rules:
                  not_empty: true
                  allow_values:
                    - AB
                    - MB
                    - NL
                    - NS
                    - PE
                  length: 2
                  is_trimmed: true
                  is_uppercase: true
                  is_alnum: true
                  is_alpha: true
                aggregate_rules:
                  count_empty: 0
                  count_not_empty: 9
                  count_distinct: 5

              - name: seq
                example: '1'
                rules:
                  not_empty: true
                  length: 1
                  is_trimmed: true
                  is_int: true
                  num_min: 1
                  num_max: 9
                  is_angle: true
                  is_latitude: true
                aggregate_rules:
                  is_unique: true
                  sorted:
                    - asc
                    - numeric
                  sum: 45.0
                  average: 5.0
                  count_empty: 0
                  count_not_empty: 9
                  count_distinct: 9
                  count_positive: 9
                  count_negative: 0
                  count_zero: 0
                  count_even: 4
                  count_odd: 5
                  count_prime: 4
                  median: 5.0
                  harmonic_mean: 3.181371861411138
                  geometric_mean: 4.1471662743969135
                  contraharmonic_mean: 6.333333333333333
                  root_mean_square: 5.627314338711377
                  trimean: 5.0
                  cubic_mean: 6.082201995573399
                  percentile:
                    - 95.0
                    - 8.6
                  midhinge: 5.0
                  mean_abs_dev: 2.2222222222222223
                  median_abs_dev: 2.0
                  population_variance: 6.666666666666667
                  sample_variance: 7.5
                  stddev: 2.7386127875258306
                  stddev_pop: 2.581988897471611
                  coef_of_var: 0.5477225575051661
                  interquartile_mean: 5.0

              - name: seq(50)
                example: '50'
                rules:
                  not_empty: true
                  length: 2
                  is_trimmed: true
                  is_int: true
                  num_min: 50
                  num_max: 58
                  is_angle: true
                  is_latitude: true
                aggregate_rules:
                  is_unique: true
                  sorted:
                    - asc
                    - numeric
                  sum: 486.0
                  average: 54.0
                  count_empty: 0
                  count_not_empty: 9
                  count_distinct: 9
                  count_positive: 9
                  count_negative: 0
                  count_zero: 0
                  count_even: 5
                  count_odd: 4
                  count_prime: 1
                  median: 54.0
                  harmonic_mean: 53.87632514574434
                  geometric_mean: 53.93818172400285
                  contraharmonic_mean: 54.123456790123456
                  root_mean_square: 54.06169315390211
                  trimean: 54.0
                  cubic_mean: 54.12317560925642
                  percentile:
                    - 95.0
                    - 57.6
                  midhinge: 54.0
                  mean_abs_dev: 2.2222222222222223
                  median_abs_dev: 2.0
                  population_variance: 6.666666666666667
                  sample_variance: 7.5
                  stddev: 2.7386127875258306
                  stddev_pop: 2.581988897471611
                  coef_of_var: 0.05071505162084872
                  interquartile_mean: 54.0

              - name: sentence
                example: 'Me cenuz la iwiluse gu na panu jazigca asafu horte gur va atautjen.'
                rules:
                  not_empty: true
                  length_min: 67
                  length_max: 109
                  is_trimmed: true
                  is_capitalize: true
                  is_sentence: true
                  word_count_min: 12
                  word_count_max: 18
                aggregate_rules:
                  is_unique: true
                  count_empty: 0
                  count_not_empty: 9
                  count_distinct: 9

              - name: state
                example: CT
                rules:
                  not_empty: true
                  length: 2
                  is_trimmed: true
                  is_uppercase: true
                  is_usa_state: true
                  is_alnum: true
                  is_alpha: true
                aggregate_rules:
                  count_empty: 0
                  count_not_empty: 9
                  count_distinct: 8

              - name: street
                example: 'Bake Path'
                rules:
                  not_empty: true
                  length_min: 8
                  length_max: 13
                  is_trimmed: true
                  is_capitalize: true
                  is_sentence: true
                  word_count: 2
                aggregate_rules:
                  is_unique: true
                  count_empty: 0
                  count_not_empty: 9
                  count_distinct: 9

              - name: string
                example: ']@W$eCD'
                rules:
                  not_empty: true
                  length_min: 5
                  length_max: 18
                  is_trimmed: true
                aggregate_rules:
                  is_unique: true
                  count_empty: 0
                  count_not_empty: 9
                  count_distinct: 9

              - name: string(5)
                example: NfP(J
                rules:
                  not_empty: true
                  length: 5
                  is_trimmed: true
                aggregate_rules:
                  is_unique: true
                  count_empty: 0
                  count_not_empty: 9
                  count_distinct: 9

              - name: word
                example: zuc
                rules:
                  not_empty: true
                  length_min: 2
                  length_max: 7
                  is_trimmed: true
                  is_lowercase: true
                  is_slug: true
                  is_alnum: true
                  is_alpha: true
                aggregate_rules:
                  is_unique: true
                  count_empty: 0
                  count_not_empty: 9
                  count_distinct: 9

              - name: yn
                example: 'Y'
                rules:
                  not_empty: true
                  allow_values:
                    - 'N'
                    - 'Y'
                  length: 1
                  is_trimmed: true
                  is_uppercase: true
                  is_consonant: true
                  is_alnum: true
                  is_alpha: true
                aggregate_rules:
                  count_empty: 0
                  count_not_empty: 9
                  count_distinct: 2

              - name: zip
                example: '70604'
                rules:
                  not_empty: true
                  length: 5
                  is_trimmed: true
                  is_int: true
                  num_min: 27476
                  num_max: 72068
                aggregate_rules:
                  is_unique: true
                  sum: 445283.0
                  average: 49475.88888888889
                  count_empty: 0
                  count_not_empty: 9
                  count_distinct: 9
                  count_positive: 9
                  count_negative: 0
                  count_zero: 0
                  count_even: 6
                  count_odd: 3
                  count_prime: 2
                  median: 49018.0
                  harmonic_mean: 42726.801331982395
                  geometric_mean: 46104.09574906215
                  contraharmonic_mean: 55693.48830069866
                  root_mean_square: 52492.71224655857
                  trimean: 48800.125
                  cubic_mean: 55004.95779000642
                  percentile:
                    - 95.0
                    - 71482.4
                  midhinge: 48582.25
                  mean_abs_dev: 15391.43209876543
                  median_abs_dev: 20579.0
                  population_variance: 307621257.65432096
                  sample_variance: 346073914.8611111
                  stddev: 18603.061975414454
                  stddev_pop: 17539.135031532227
                  coef_of_var: 0.3760025821303083
                  interquartile_mean: 49527.6

              - name: zip9
                example: 65424-5103
                rules:
                  not_empty: true
                  length: 10
                  is_trimmed: true
                  is_slug: true
                aggregate_rules:
                  is_unique: true
                  count_empty: 0
                  count_not_empty: 9
                  count_distinct: 9

            YAML;

        isSame(self::maskAges($expected), self::maskAges($actual));
        isSame(0, $exitCode, $actual);

        \file_put_contents(PROJECT_ROOT . '/build/demo.schema.yml', $actual);

        [$actual, $exitCode] = Tools::virtualExecution('validate-csv', [
            'csv'    => './tests/fixtures/big_header.csv',
            'schema' => PROJECT_ROOT . '/build/demo.schema.yml',
        ]);
        isContain('Pairs by pattern: 1', $actual);
        isSame(0, $exitCode, $actual);
    }

    public function testWithHeaderOneLine(): void
    {
        [$actual, $exitCode] = Tools::virtualExecution('create-schema', [
            'csv'          => './tests/fixtures/demo.csv',
            'header'       => 'true',
            'lines'        => 1,
            'check-syntax' => null,
        ]);

        $expected = <<<'YAML'
            # Based on CSV "./tests/fixtures/demo.csv"
            name: 'Schema for demo.csv'
            description: |-
              CSV file ./tests/fixtures/demo.csv
              Suggested schema based on the first 1 lines.
              Please REVIEW IT BEFORE using.
            filename_pattern: /demo\.csv$/
            columns:
              - name: Name
                example: Clyde
                rules:
                  not_empty: true
                  exact_value: Clyde
                  allow_values:
                    - Clyde
                  length: 5
                  is_trimmed: true
                  is_capitalize: true
                  is_alnum: true
                  is_alpha: true
                aggregate_rules:
                  is_unique: true
                  count: 1
                  count_empty: 0
                  count_not_empty: 1
                  count_distinct: 1

              - name: City
                example: Rivsikgo
                rules:
                  not_empty: true
                  exact_value: Rivsikgo
                  allow_values:
                    - Rivsikgo
                  length: 8
                  is_trimmed: true
                  is_capitalize: true
                  is_base64: true
                  is_bic: true
                  is_alnum: true
                  is_alpha: true
                aggregate_rules:
                  is_unique: true
                  count_empty: 0
                  count_not_empty: 1
                  count_distinct: 1

              - name: Float
                example: '4825.185'
                rules:
                  not_empty: true
                  exact_value: '4825.185'
                  allow_values:
                    - '4825.185'
                  length: 8
                  is_trimmed: true
                  is_float: true
                  num: 4825.185
                  precision: 3
                  is_date: true
                  date: '4825-07-04'
                  date_age: 2799
                aggregate_rules:
                  is_unique: true
                  sum: 4825.185
                  average: 4825.185
                  count_empty: 0
                  count_not_empty: 1
                  count_distinct: 1
                  count_positive: 1
                  count_negative: 0
                  count_zero: 0
                  count_even: 0
                  count_odd: 1
                  count_prime: 0
                  median: 4825.185
                  harmonic_mean: 4825.185
                  geometric_mean: 4825.184999999998
                  contraharmonic_mean: 4825.185
                  root_mean_square: 4825.185
                  trimean: 4825.185
                  cubic_mean: 4825.184999999999
                  percentile:
                    - 95.0
                    - 4825.185
                  midhinge: 4825.185
                  mean_abs_dev: 0.0
                  median_abs_dev: 0.0
                  population_variance: 0.0
                  sample_variance: 0.0
                  stddev: 0.0
                  stddev_pop: 0.0
                  coef_of_var: 0.0
                  interquartile_mean: 4825.185

              - name: Birthday
                example: '2000-01-01'
                rules:
                  not_empty: true
                  exact_value: '2000-01-01'
                  allow_values:
                    - '2000-01-01'
                  length: 10
                  is_trimmed: true
                  is_date: true
                  is_leap_year: true
                  date: '2000-01-01'
                  date_format: Y-m-d
                  date_age: 25
                  is_slug: true
                aggregate_rules:
                  is_unique: true
                  count_empty: 0
                  count_not_empty: 1
                  count_distinct: 1

              - name: 'Favorite color'
                example: green
                rules:
                  not_empty: true
                  exact_value: green
                  allow_values:
                    - green
                  length: 5
                  is_trimmed: true
                  is_lowercase: true
                  is_slug: true
                  is_public_domain_suffix: true
                  is_geohash: true
                  is_alnum: true
                  is_alpha: true
                aggregate_rules:
                  is_unique: true
                  count_empty: 0
                  count_not_empty: 1
                  count_distinct: 1

            YAML;

        isSame(self::maskAges($expected), self::maskAges($actual));
        isSame(0, $exitCode, $actual);
    }

    /**
     * Suggested `date_age*` values are relative to the current date, so their exact numbers
     * drift over time (a time-bomb for hardcoded fixtures). Mask them on both sides;
     * everything else is still compared strictly.
     */
    private static function maskAges(string $yaml): string
    {
        return (string)\preg_replace('/^(\s+date_age(?:_min|_max)?): -?\d+$/m', '$1: <AGE>', $yaml);
    }
}
