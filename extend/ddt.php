<?php
function kh_web_font()
{
 add_stylesheet('<link rel="stylesheet" href="https://webfontworld.github.io/NexonLv2Gothic/NexonLv2Gothic.css">', 0);
 add_stylesheet('<style> body { font-family: "NEXONLv2Gothic", sans-serif !important; } </style>');
}
add_event('tail_sub', 'kh_web_font');