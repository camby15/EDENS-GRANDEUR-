<?php

use Spatie\Newsletter\Drivers\MailChimpDriver;

return [

    /*
     * The driver used to interact with the newsletter API.
     * You may use "log" or "null" to prevent calling the API.
     */
    'driver' => env('NEWSLETTER_DRIVER', MailChimpDriver::class),

    /**
     * These arguments will be given to the driver.
     */
    'driver_arguments' => [
        'api_key' => env('MAILCHIMP_APIKEY', env('NEWSLETTER_API_KEY')),
        'endpoint' => env('NEWSLETTER_ENDPOINT'),
    ],

    /*
     * The list name to use when no list name is specified in a method.
     */
    'default_list_name' => 'subscribers',

    'lists' => [

        /*
         * This key is used to identify this list. It can be used
         * as the listName parameter provided in the various methods.
         */
        'subscribers' => [

            /*
             * A MailChimp list id. Check the MailChimp docs if you don't know
             * how to get this value:
             * http://kb.mailchimp.com/lists/managing-subscribers/find-your-list-id.
             */
            'id' => env('MAILCHIMP_LIST_ID', env('NEWSLETTER_LIST_ID')),
        ],
    ],
];
