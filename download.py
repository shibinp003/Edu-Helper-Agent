import urllib.request
import ssl

ssl._create_default_https_context = ssl._create_unverified_context
url = "https://windows.php.net/downloads/releases/php-8.2.18-nts-Win32-vs16-x64.zip"
print("Downloading...")
urllib.request.urlretrieve(url, "C:\\Users\\rahul\\php.zip")
print("Done.")
