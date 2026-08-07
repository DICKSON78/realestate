<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Tanzanian PAYE income tax brackets (monthly, after NSSF deduction)
    |--------------------------------------------------------------------------
    |
    | Each bracket: [upper_limit, base_tax, marginal_rate].
    | Base tax is the cumulative tax due up to the previous bracket's upper limit.
    |
    */
    'paye_brackets' => [
        [270000, 0, 0.00],
        [520000, 0, 0.08],
        [760000, 20000, 0.20],
        [1000000, 68000, 0.25],
    ],

    'paye_top_rate' => 0.30,

    /*
    |--------------------------------------------------------------------------
    | NSSF (National Social Security Fund)
    |--------------------------------------------------------------------------
    |
    | Employee and employer each contribute 10% of gross salary. When a
    | contribution ceiling is published by NSSF, set it below; 0 disables the cap.
    |
    */
    'nssf_employee_rate' => 0.10,
    'nssf_employer_rate' => 0.10,
    'nssf_ceiling' => 0,

    /*
    |--------------------------------------------------------------------------
    | NHIF / SHIB contributions (monthly schedule by gross salary)
    |--------------------------------------------------------------------------
    */
    'nhif_schedule' => [
        100000 => 5000,
        200000 => 8000,
        300000 => 12000,
        400000 => 16000,
        500000 => 20000,
        600000 => 24000,
        700000 => 28000,
        800000 => 32000,
        900000 => 36000,
        1000000 => 40000,
    ],
    'nhif_max' => 50000,

    /*
    |--------------------------------------------------------------------------
    | Employer-only levies
    |--------------------------------------------------------------------------
    |
    | SDL (Skills and Development Levy) and WCF (Workers Compensation Fund)
    | are paid by the employer on top of gross payroll and do not reduce
    | the employee's take-home pay. Set to 0 to disable.
    |
    */
    'sdl_rate' => 0.04,
    'wcf_rate' => 0.01,

    /*
    |--------------------------------------------------------------------------
    | Withholding tax on taxable allowances
    |--------------------------------------------------------------------------
    |
    | Applied to housing/transport/medical/meal/other allowances + bonus when
    | the rate is greater than 0. Leave at 0 to disable WHT on allowances.
    |
    */
    'allowance_wht_rate' => 0.0,
];
