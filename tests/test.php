<?php
require __DIR__ . '/../src/MalibuProvider.php';
if (MalibuDrupal\MalibuProvider::chatEndpoint() !== 'https://api.malibu.tech/v1/chat/completions') exit(1);
if (!str_contains(MalibuDrupal\MalibuProvider::KEYS_URL, 'ref=ghdrupal')) exit(1);
echo "OK\n";
