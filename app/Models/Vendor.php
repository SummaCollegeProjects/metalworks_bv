<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vendor extends Model
{
    /**
     * The tab le associated with the model.
     *
     * @var string
     */
    protected $table = 'leveranciers_info';

    // The primary key column in the existing database
    protected $primaryKey = 'leveranciersnummer';

    // Assume leveranciersnummer is an integer auto-incrementing id in the DB.
    // If it's not auto-incrementing or not an int, update these accordingly.
    public $incrementing = true;
    protected $keyType = 'int';

    // Use Dutch timestamp column names used in the database
    public $timestamps = true;
    const CREATED_AT = 'aangemaakt_op';
    const UPDATED_AT = 'bijgewerkt_op';

    // Mass assignable attributes matching the user's list (Dutch column names)
    protected $fillable = [
        'bedrijfsnaam',
        'contactpersoon',
        'email',
        'telefoonnummer',
        'adres',
        'postcode',
        'plaats',
        'land',
        'kvk_nummer',
        'btw_nummer',
        'bankrekening',
    ];

    // Casts and date handling
    protected $casts = [
        'aangemaakt_op' => 'datetime',
        'bijgewerkt_op' => 'datetime',
    ];

    // Guard the primary key to avoid accidental mass assignment / modification
    protected $guarded = ['leveranciersnummer'];
}
