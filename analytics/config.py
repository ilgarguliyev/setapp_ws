import os

BASE_DIR = os.path.dirname(os.path.abspath(__file__))

CREDENTIALS_PATH = os.path.join(BASE_DIR, ".credentials", "ga-sc-key.json")

# GA4 numeric property ID (not the G-XXXX measurement ID).
# Find at: GA4 → Admin → Property Settings → Property ID
GA4_PROPERTY_ID = "510753948"

# GSC can be either domain-level or URL-prefix. If domain-verified: "sc-domain:setapp.az"
# If URL-prefix verified: "https://setapp.az/"
GSC_SITE_URL = "sc-domain:setapp.az"