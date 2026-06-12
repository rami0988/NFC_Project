from smartcard.System import readers
from smartcard.util import toHexString
import sys
import time


URI_PREFIXES = {
    "http://www.": 0x01,
    "https://www.": 0x02,
    "http://": 0x03,
    "https://": 0x04,
}


def build_payload(url: str):
    for prefix, code in URI_PREFIXES.items():
        if url.startswith(prefix):
            return [code] + list(url[len(prefix):].encode("utf-8"))

    # Custom scheme or unknown prefix.
    return [0x00] + list(url.encode("utf-8"))


def get_url():
    default_url = "casher://nfc"
    if "--url" in sys.argv:
        index = sys.argv.index("--url")
        if index + 1 < len(sys.argv):
            return sys.argv[index + 1]
    if len(sys.argv) > 1:
        return sys.argv[1]
    return default_url


def main():
    url = get_url()
    print("Writing URL:", url)

    payload = build_payload(url)
    package_name = "com.example.casher"

    uri_record = [0x91, 0x01, len(payload), 0x55] + payload
    aar_payload = list(package_name.encode("utf-8"))
    aar_type = list("android.com:pkg".encode("utf-8"))
    aar_record = [0x54, len(aar_type), len(aar_payload)] + aar_type + aar_payload

    record_body = uri_record + aar_record
    ndef = [0x03, len(record_body)] + record_body + [0xFE]

    available_readers = readers()
    if not available_readers:
        print("No reader")
        sys.exit(1)

    reader = available_readers[0]
    print("Reader:", reader)

    conn = reader.createConnection()
    while True:
        try:
            conn.connect()
            break
        except Exception:
            print("Waiting for tag...")
            time.sleep(1)

    print("Tag connected")

    uid, sw1, sw2 = conn.transmit([0xFF, 0xCA, 0x00, 0x00, 0x00])
    print("UID:", toHexString(uid), hex(sw1), hex(sw2))

    page = 4
    for i in range(0, len(ndef), 4):
        chunk = ndef[i:i + 4]
        while len(chunk) < 4:
            chunk.append(0x00)

        _, sw1, sw2 = conn.transmit([0xFF, 0xD6, 0x00, page, 0x04] + chunk)
        print(f"Page {page}: {hex(sw1)} {hex(sw2)}")
        if sw1 != 0x90:
            print("WRITE FAILED")
            sys.exit(1)
        page += 1

    print("URL WRITE COMPLETE")
    print("Tap with phone")


if __name__ == "__main__":
    main()
