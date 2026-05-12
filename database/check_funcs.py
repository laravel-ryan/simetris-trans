import os
p = 'd:/laragon/www/simuptd-kemenkes/database/public'
for f in sorted(os.listdir(p)):
    if not f.startswith('function-'):
        continue
    c = open(p+'/'+f, encoding='utf-8').read()
    has_lang = 'LANGUAGE' in c
    has_or = 'OR REPLACE' in c
    has_ds = '$;' in c
    print(f'{f}: LANGUAGE={has_lang}, OR_REPLACE={has_or}, dollar_semi={has_ds}')
