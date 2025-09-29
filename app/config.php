return [
  'db' => [
    'dsn'  => getenv('DB_DSN'),
    'user' => getenv('DB_USER'),
    'pass' => getenv('DB_PASS'),
  ],
  'webhook_secret' => getenv('WEBHOOK_SECRET')
];
