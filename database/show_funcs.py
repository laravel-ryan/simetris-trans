import os
p = 'd:/laragon/www/simuptd-kemenkes/database/public'
for fname in ('function-lap_b1_donor.sql', 'function-lap_b2_donor.sql', 'function-nvl.sql'):
    print(f'\n=== {fname} ===')
    c = open(p+'/'+fname, encoding='utf-8').read()
    # find CREATE line
    idx = c.find('CREATE OR REPLACE')
    print(c[idx:idx+500])
