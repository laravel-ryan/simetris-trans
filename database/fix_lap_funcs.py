import os

SQL_DIR = 'd:/laragon/www/simuptd-kemenkes/database/public'

# Fix lap_b1_donor: replace RETURNS SETOF record -> RETURNS TABLE(...)
B1_RETURNS = 'RETURNS TABLE("USIA" text, "TOTALDONOR" bigint, "LAKI" bigint, "PEREMPUAN" bigint, "LAIN" bigint, "SUKARELA" bigint, "PENGGANTI" bigint, "SUKARELACEKALPERMANEN" bigint, "PENGGANTICEKALPERMANEN" bigint, "SUKARELACEKALSEMENTARA" bigint, "PENGGANTICEKALSEMENTARA" bigint)'

B2_RETURNS = 'RETURNS TABLE("USIA" text, "TOTALDONOR" bigint, "OPOSBARU" bigint, "ONEGBARU" bigint, "APOSBARU" bigint, "ANEGBARU" bigint, "BPOSBARU" bigint, "BNEGBARU" bigint, "ABPOSBARU" bigint, "ABNEGBARU" bigint, "TDKTAHUPOSBARU" bigint, "TDKTAHUNEGBARU" bigint, "OPOS" bigint, "ONEG" bigint, "APOS" bigint, "ANEG" bigint, "BPOS" bigint, "BNEG" bigint, "ABPOS" bigint, "ABNEG" bigint, "TDKTAHUPOS" bigint, "TDKTAHUNEG" bigint)'

fixes = {
    'function-lap_b1_donor.sql': ('RETURNS SETOF record', B1_RETURNS),
    'function-lap_b2_donor.sql': ('RETURNS SETOF record', B2_RETURNS),
}

for fname, (old, new) in fixes.items():
    fpath = os.path.join(SQL_DIR, fname)
    with open(fpath, 'r', encoding='utf-8') as fh:
        c = fh.read()
    if old in c:
        c = c.replace(old, new)
        with open(fpath, 'w', encoding='utf-8') as fh:
            fh.write(c)
        print(f'Fixed {fname}')
    else:
        print(f'Pattern not found in {fname}')
