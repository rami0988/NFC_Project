from smartcard.System import readers
from smartcard.util import toHexString
import time

# --------------------------------
# URL
# --------------------------------
URL = "google.com"

# --------------------------------
# Build URL NDEF
# --------------------------------

url_bytes = URL.encode()

payload = [0x01] + list(url_bytes)
# 0x01 = http://www.
# 0x04 = https://

record = [
    0xD1,
    0x01,
    len(payload),
    0x55
] + payload

ndef = [
    0x03,
    len(record)
] + record + [
    0xFE
]

# --------------------------------
# Reader
# --------------------------------
r = readers()

if not r:
    print("❌ No reader")
    exit()

reader = r[0]
print("✅ Reader:", reader)

conn = reader.createConnection()

# --------------------------------
# Wait for tag
# --------------------------------
while True:
    try:
        conn.connect()
        break
    except:
        print("⌛ Waiting for tag...")
        time.sleep(1)

print("📲 Tag connected")

# --------------------------------
# UID
# --------------------------------
uid_cmd = [0xFF, 0xCA, 0x00, 0x00, 0x00]

uid, sw1, sw2 = conn.transmit(uid_cmd)

print("🔑 UID:", toHexString(uid))

# --------------------------------
# ERASE OLD DATA
# --------------------------------
print("\n🧹 Erasing old data...")

# erase pages 4 -> 40
for page in range(4, 40):

    erase_cmd = [
        0xFF,
        0xD6,
        0x00,
        page,
        0x04,
        0x00,
        0x00,
        0x00,
        0x00
    ]

    _, sw1, sw2 = conn.transmit(erase_cmd)

    if sw1 != 0x90:
        print(f"❌ Erase failed at page {page}")
        break

print("✅ Erase complete")

# --------------------------------
# WRITE NEW NDEF
# --------------------------------
print("\n📝 Writing new URL...")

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

    _, sw1, sw2 = conn.transmit(write_cmd)

    print(f"Page {page}:", hex(sw1), hex(sw2))

    if sw1 != 0x90:
        print("❌ WRITE FAILED")
        break

    page += 1

print("\n✅ NEW NDEF WRITTEN")
print("📱 Scan with your phone")