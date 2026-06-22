#!/usr/bin/env python3
import sys
import json
import os
from dbfread import DBF

DBF_DIR = '/home/yudi/dev/rde'


def find_dbf(table_name):
    import fnmatch
    name = table_name.upper()

    # First, check case-insensitive by scanning directory
    if os.path.isdir(DBF_DIR):
        all_files = os.listdir(DBF_DIR)
        for f in all_files:
            f_noext, ext = os.path.splitext(f)
            if ext.upper() != '.DBF':
                continue
            if f_noext.upper() == name:
                return os.path.join(DBF_DIR, f), f_noext

    alt_names = [name]
    if name == 'TRNPRD':
        alt_names.append('TRNPRD_')
    elif name == 'TRNPRH':
        alt_names.append('TRNPRH_')
    elif name == 'MSTCST':
        alt_names.append('MSTCSTP')
    elif name == 'MSTFIF':
        alt_names.insert(0, 'FIFO')
    elif name == 'MSTAVG':
        alt_names.insert(0, 'AVRG')
    elif name == 'FIFO':
        alt_names.append('MSTFIF')
    elif name == 'AVRG':
        alt_names.append('MSTAVG')

    for alt in alt_names:
        path = os.path.join(DBF_DIR, alt + '.DBF')
        if os.path.exists(path):
            return path, alt

    for subdir in ['OLD_DATA', 'TEST']:
        for alt in alt_names:
            for ext in ['.DBF', '.dbf']:
                path = os.path.join(DBF_DIR, subdir, alt + ext)
                if os.path.exists(path):
                    return path, alt

    return None, None


def try_read(dbf_path):
    encodings = ['latin-1', 'cp437', 'cp850']
    last_error = None
    for enc in encodings:
        try:
            dbf = DBF(dbf_path, encoding=enc, ignore_missing_memofile=True, char_decode_errors='replace')
            return dbf, enc
        except Exception as e:
            last_error = e
            continue
    raise last_error


def clean_value(value):
    if isinstance(value, (int, float)):
        return value
    if isinstance(value, str):
        value = value.strip()
        if value == '':
            return None
        try:
            return value.encode('latin-1').decode('latin-1')
        except Exception:
            return value
    if isinstance(value, bytes):
        try:
            return value.decode('latin-1').strip()
        except Exception:
            return None
    if value is None:
        return None
    return str(value).strip()


def main():
    if len(sys.argv) < 2:
        print(json.dumps({"error": "Table name required"}))
        sys.exit(1)

    table_name = sys.argv[1]
    dbf_path, resolved_name = find_dbf(table_name)

    if not dbf_path:
        print(json.dumps({"error": f"DBF file not found for table: {table_name}"}))
        sys.exit(1)

    try:
        dbf, used_enc = try_read(dbf_path)
    except Exception as e:
        print(json.dumps({"error": f"Cannot read DBF file {dbf_path}: {str(e)}"}))
        sys.exit(1)

    for record in dbf:
        row = {}
        for key, value in record.items():
            lkey = key.strip().lower()
            row[lkey] = clean_value(value)
        print(json.dumps(row))


if __name__ == '__main__':
    main()
