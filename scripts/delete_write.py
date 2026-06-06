from smartcard.System import readers
from smartcard.util import toHexString
import time
import sys

# --------------------------------
# URL
# --------------------------------
# Get URL from command-line argument or use default
URL = "images.google.com/"
if "--url" in sys.argv:
    url_index = sys.argv.index("--url")
    if url_index + 1 < len(sys.argv):
        URL = sys.argv[url_index + 1]

# --------------------------------
# Build URL NDEF
# --------------------------------

url_bytes = URL.encode()

payload = [0x01] + list(url_bytes)
# 0x01 = http://www.
# use 0x04 for https://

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
    print("❌ No reader")
    exit()

reader = r[0]
print(" Reader:", reader)

conn = reader.createConnection()

# --------------------------------
# Wait for tag
# --------------------------------
while True:
    try:
        conn.connect()
        break
    except:
        print(" Waiting for tag...")
        time.sleep(1)

print(" Tag connected")

# --------------------------------
# UID
# --------------------------------
uid_cmd = [0xFF, 0xCA, 0x00, 0x00, 0x00]

uid, sw1, sw2 = conn.transmit(uid_cmd)

print(" UID:", toHexString(uid))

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
        print(" WRITE FAILED")
        break

    page += 1

print("\n URL WRITE COMPLETE")
print(" Tap with phone")