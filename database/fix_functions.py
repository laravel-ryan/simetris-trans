#!/usr/bin/env python3
"""Fix HeidiSQL-dumped PostgreSQL function files."""

import os
import re

SQL_DIR = os.path.join(os.path.dirname(__file__), 'public')

LANG_MAP = {
    'add_months':                  'sql',
    'f_cek_hak_akses_unit':        'plpgsql',
    'f_get_noreg_dist_eks_uptd':   'sql',
    'f_get_noreg_pencatatan_uptd': 'sql',
    'f_get_no_box_barcode_uptd':   'sql',
    'f_get_no_kartu_donor':        'plpgsql',
    'f_get_no_labu_darah':         'plpgsql',
    'f_get_no_wo_labu':            'plpgsql',
    'lap_b1_donor':                'sql',
    'lap_b2_donor':                'sql',
    'months_between':              'plpgsql',
    'nvl':                         'sql',
}

fixed = 0
for fname in os.listdir(SQL_DIR):
    if not fname.startswith('function-') or not fname.endswith('.sql'):
        continue

    key = fname[len('function-'):-len('.sql')]
    lang = LANG_MAP.get(key, 'sql')
    fpath = os.path.join(SQL_DIR, fname)

    with open(fpath, 'r', encoding='utf-8') as fh:
        content = fh.read()

    original = content

    # 1. Fix broken $; -> $$ LANGUAGE lang;
    content = content.replace(' $;', f' $$ LANGUAGE {lang};')

    # 2. Add OR REPLACE
    content = content.replace('CREATE FUNCTION', 'CREATE OR REPLACE FUNCTION')

    # 3. Fix UNKNOWN type (MySQL) -> anyelement (PostgreSQL)
    if key == 'nvl':
        content = content.replace('UNKNOWN', 'anyelement')

    # 4. Fix lap_b1_donor and lap_b2_donor: OUT params without type → remove them,
    #    change RETURNS UNKNOWN -> RETURNS SETOF record
    if key in ('lap_b1_donor', 'lap_b2_donor'):
        # Remove out params that have no type (pattern: , VARNAME ,  or , VARNAME )
        content = re.sub(r',\s+[A-Z_]+\s+(?=[,)])', '', content)
        content = content.replace('RETURNS UNKNOWN', 'RETURNS SETOF record')
        content = content.replace('LANGUAGE sql', 'LANGUAGE sql ROWS 1000')

    if content != original:
        with open(fpath, 'w', encoding='utf-8') as fh:
            fh.write(content)
        print(f'  Fixed: {fname}')
        fixed += 1

print(f'\nTotal function files fixed: {fixed}')
