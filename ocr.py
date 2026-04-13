import sys
import pytesseract
from PIL import Image
import os

# Optional: Handle PDF input
from pdf2image import convert_from_path

# ✅ Set Tesseract path for Windows
tesseract_path = r'C:\Program Files\Tesseract-OCR\tesseract.exe'
pytesseract.pytesseract.tesseract_cmd = tesseract_path

# ✅ Check if Tesseract exists
if not os.path.isfile(tesseract_path):
    print(f"ERROR: OCR FAILED - Tesseract not found at {tesseract_path}. Please install it and add to PATH.")
    sys.exit(1)

# ✅ Check for input file
if len(sys.argv) < 2:
    print("ERROR: No file path provided.")
    sys.exit(1)

file_path = sys.argv[1]
file_ext = os.path.splitext(file_path)[1].lower()

try:
    if file_ext == '.pdf':
        # Convert first page of PDF to image
        images = convert_from_path(file_path, first_page=1, last_page=1)
        image = images[0]
    else:
        # Load image directly
        image = Image.open(file_path)

    # Perform OCR and convert to uppercase
    text = pytesseract.image_to_string(image).upper()

    # Try to extract just the NAME line
    lines = text.split('\n')
    name_line = ""
    for line in lines:
        if "NAME" in line:
            name_line = line.strip()
            break

    # Extract only first 2 or 3 words after "NAME"
    name_parts = name_line.replace("NAME", "").replace(":", "").strip().split()
    cleaned_name = " ".join(name_parts[:2])  # You can use 3 if needed

    # Output both if needed
    print(text)  # Full OCR text (optional for PHP to parse)
    print("EXTRACTED_NAME:", cleaned_name)  # Use this tag to find the name line in PHP if needed

except Exception as e:
    print("ERROR: OCR FAILED -", str(e))
    sys.exit(1)
