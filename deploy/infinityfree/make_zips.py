"""Split the app folder into ZIP parts small enough for a web file manager upload (~7 MB each).

usage: python make_zips.py <app_dir> <out_dir>
Each part keeps paths relative to app_dir, so extracting all parts into htdocs rebuilds the app.
"""
import os
import sys
import zipfile

LIMIT = 7 * 1024 * 1024
app_dir, out_dir = sys.argv[1], sys.argv[2]
os.makedirs(out_dir, exist_ok=True)

files = []
for base, dirs, names in os.walk(app_dir):
    dirs.sort()
    for name in sorted(names):
        full = os.path.join(base, name)
        files.append((os.path.relpath(full, app_dir).replace(os.sep, "/"), full))

part, size, archive = 0, 0, None


def open_part():
    global part, size, archive
    if archive:
        archive.close()
    part += 1
    size = 0
    archive = zipfile.ZipFile(os.path.join(out_dir, f"soulensis-part{part:02d}.zip"), "w", zipfile.ZIP_DEFLATED, compresslevel=9)


open_part()
for rel, full in files:
    archive.write(full, rel)
    archive.fp.flush()
    size = archive.fp.tell()
    if size > LIMIT:
        open_part()
archive.close()
print(f"{part} zip parts, {len(files)} files")
