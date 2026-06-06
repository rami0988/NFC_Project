from smartcard.System import readers
from smartcard.util import toHexString
import time
import sys

if hasattr(sys.stdout, 'reconfigure'):
    sys.stdout.reconfigure(encoding='utf-8', errors='replace')

# --------------------------------
# URL
# --------------------------------
URL = sys.argv[1] if len(sys.argv) > 1 else "google.com"
print("Writing URL:", URL)

# --------------------------------
# Build URL NDEF
# --------------------------------

url_bytes = URL.encode()

payload = [0x00] + list(url_bytes)
# 0x00 = no prefix
# 0x01 = http://www.
# 0x04 = https://

record = [
    0xD1,                   # Header
    0x01,                   # Type Length
    len(payload),           # Payload Length
    0x55                    # URI Type
] + payload

ndef = [
    0x03,                   # TLV
    len(record)
] + record + [
    0xFE                    # Terminator
]

# --------------------------------
# Reader
# --------------------------------
r = readers()

if not r:
    print("No reader")
    exit()

reader = r[0]
print("Reader:", reader)

conn = reader.createConnection()

# --------------------------------
# Wait for tag
# --------------------------------
while True:
    try:
        conn.connect()
        break
    except:
        print("Waiting for tag...")
        time.sleep(1)

print("Tag connected")

# --------------------------------
# UID
# --------------------------------
uid_cmd = [0xFF, 0xCA, 0x00, 0x00, 0x00]

uid, sw1, sw2 = conn.transmit(uid_cmd)

print("UID:", toHexString(uid))

# --------------------------------
# WRITE NDEF
# --------------------------------
page = 4

for i in range(0, len(ndef), 4):

    chunk = ndef[i:i+4]

    while len(chunk) < 4:
        chunk.append(0x00)

    write_cmd = [
        0xFF,
        0xD6,
        0x00,
        page,
        0x04
    ] + chunk

    response, sw1, sw2 = conn.transmit(write_cmd)

    print(f"Page {page}:", hex(sw1), hex(sw2))

    if sw1 != 0x90:
        print("WRITE FAILED")
        sys.exit(1)

    page += 1

print("\nURL WRITE COMPLETE")
print("Tap with phone")
sys.exit(0)