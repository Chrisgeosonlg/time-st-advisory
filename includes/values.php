<?php // "Our values" on the Who we are page: name, meaning, line drawing.
// Every drawing is 200 x 120 and its line enters and leaves at height 100, so the row joins into one line.
$values = [
  ['Sound judgement', 'We weigh each situation carefully before we advise.',
    'M0 100C25 100 40 108 70 102 84 99 116 99 130 102 160 108 175 100 200 100M100 100V20M54 36C74 20 126 20 146 36M54 36L36 70M54 36L72 70M34 70H74C72 88 36 88 34 70M146 36L128 70M146 36L164 70M126 70H166C164 88 128 88 126 70'],
  ['Confidentiality', 'We handle employee and company matters with discretion.',
    'M0 100C25 100 40 108 64 100V60Q64 52 72 52H128Q136 52 136 60V100C160 108 175 100 200 100M64 100C88 106 112 106 136 100M78 52V38C78 8 122 8 122 38V52M100 80V88M100 80C92 80 92 68 100 68 108 68 108 80 100 80'],
  ['Professionalism', 'We hold our work to a high and consistent standard.',
    'M0 100C25 100 35 108 54 100V52Q54 44 62 44H138Q146 44 146 52V100C165 108 175 100 200 100M54 100C85 106 115 106 146 100M82 44V34Q82 26 90 26H110Q118 26 118 34V44M54 66C68 74 82 76 94 76M106 76C118 76 132 74 146 66M94 70H106V84H94Z'],
  ['Business understanding', 'We match our solutions to each client’s objectives.',
    'M0 100C20 100 35 106 52 100V78H74V100C78 102 84 102 88 100V62H110V100C114 102 120 102 124 100V46H146V100C165 106 180 100 200 100M50 58C82 54 112 40 140 16M122 16L141 15 138 33'],
  ['People first', 'We remember that behind every organisation there are people.',
    'M0 100C20 100 32 104 46 100 46 56 106 56 106 100 120 104 134 104 152 100 170 96 180 100 200 100M46 100C66 105 86 105 106 100M76 60C54 60 54 26 76 26 98 26 98 60 76 60M100 78C116 62 152 66 152 100M126 66C108 66 108 36 126 36 144 36 144 66 126 66'],
]; ?>
<section class="pad" id="values"><div class="wrap"><h2>Our values</h2>
<p class="lead after">Managing people well takes more than policies and procedures. These five values guide the way we work:</p>
<dl class="values"><?php foreach ($values as [$name, $text]): ?><div><dt><?= $name ?>:</dt> <dd><?= $text ?></dd></div><?php endforeach ?></dl>
<svg width="0" height="0" class="defs" aria-hidden="true"><linearGradient id="thread" gradientUnits="userSpaceOnUse" x1="0" x2="200" y1="0" y2="0"><stop stop-color="#E5A323"/><stop offset=".3" stop-color="#4A2B20"/><stop offset=".7" stop-color="#4A2B20"/><stop offset="1" stop-color="#E5A323"/></linearGradient></svg>
<ul class="thread" aria-hidden="true"><?php foreach ($values as [$name, , $draw]): ?><li><svg viewBox="0 0 200 120"><path d="<?= $draw ?>"/></svg><?= $name ?></li><?php endforeach ?></ul></div></section>
