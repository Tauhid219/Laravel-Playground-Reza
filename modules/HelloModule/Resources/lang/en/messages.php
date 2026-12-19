<?php

// Read as __('hello-module::messages.key'), registered by loadTranslationsFrom().

return [
    'greetings_heading' => 'Greetings from the database',
    'no_greetings' => 'No greetings yet. Run php artisan db:seed to create some.',
    'wave' => 'Wave',
    'waves' => '{0} Nobody has waved yet.|{1} You waved once.|[2,*] You waved :count times.',
];
