# Excel Import Troubleshooting Guide

## Issue: Products Not Appearing After Excel Import

If your products are not showing after uploading an Excel file, follow this guide to ensure proper formatting.

## Required File Format

Your Excel file **MUST** have this exact structure:

### Row 1 (Header Row - Required):
```
| Brand | Item Code | Description | Cost of Goods | Selling Price |
| A     | B         | C           | D             | E             |
```

### Row 2 onwards (Data Rows):
```
| Brand Name    | Product Code | Product Description      | 50.00 | 99.99 |
| ABC Inc       | LAP-001      | Dell Laptop 15 inch     | 800   | 999.99|
| Tech Company  | MOU-001      | Wireless Mouse          | 25    | 49.99 |
```

## Important Requirements

1. **Column A - Brand**: The brand name (e.g., "ABC Inc", "Dell", "HP")
   - Can be blank but must exist

2. **Column B - Item Code**: Unique product code/SKU
   - Must be unique (no duplicates)
   - Cannot be blank
   - Examples: LAP-001, PROD-12345, SKU123

3. **Column C - Description**: Product name/description
   - The product name that will appear in inventory
   - Cannot be blank
   - Examples: "Dell Laptop 15 inch", "Wireless Mouse"

4. **Column D - Cost of Goods**: Cost price as a NUMBER
   - Must be a valid number (50, 50.00, 50.5)
   - Do NOT include currency symbols ($, €, £)
   - Do NOT use commas (use 1000.50 not 1,000.50)
   - Cannot be blank

5. **Column E - Selling Price**: Retail price as a NUMBER
   - Must be a valid number (99.99, 100, 99.5)
   - Do NOT include currency symbols ($, €, £)
   - Do NOT use commas (use 1000.50 not 1,000.50)
   - Cannot be blank

## Common Mistakes

❌ **WRONG**:
```
Brand,Item Code,Description,Cost,Price
ABC Inc,$800.00,"Laptop, 15 inch",800.00,999.99
```
- Currency symbol in cost column
- Commas in description (breaks CSV format)
- Extra spaces in column data

✅ **CORRECT**:
```
Brand,Item Code,Description,Cost of Goods,Selling Price
ABC Inc,LAP-001,Dell Laptop 15 inch,800.00,999.99
```

## Creating the Excel File Properly

### Using Microsoft Excel:
1. Open Excel
2. Create headers in Row 1:
   - A1: Brand
   - B1: Item Code
   - C1: Description
   - D1: Cost of Goods
   - E1: Selling Price
3. Enter data starting from Row 2
4. **Save as .xlsx format** (not .xls or .csv)
5. Close the file before uploading

### Using Google Sheets:
1. Create a new sheet
2. Add headers and data
3. Click **File → Download → Microsoft Excel (.xlsx)**
4. Upload the downloaded .xlsx file

### Using CSV Format:
1. Create a file with this exact format:
```
Brand,Item Code,Description,Cost of Goods,Selling Price
ABC Inc,LAP-001,Dell Laptop 15 inch,800.00,999.99
Tech,MOU-001,Wireless Mouse,25.00,49.99
```
2. Save as `.csv` file
3. Upload to the system

## Validation Rules During Import

The system will check:

✓ **5 columns exist** in each row
✓ **No empty required fields**:
   - Brand (can be empty, but column must exist)
   - Item Code (cannot be empty)
   - Description (cannot be empty)  
   - Cost of Goods (cannot be empty)
   - Selling Price (cannot be empty)
✓ **Valid numbers** for Cost and Price:
   - Cost must be >= 0
   - Price must be >= 0
✓ **Unique Item Codes** (no duplicates)
✓ **Numeric only** for Cost and Price columns

## Error Messages Explained

| Error | Cause | Solution |
|-------|-------|----------|
| "Missing required fields" | A row has empty cells | Fill in all 5 columns (Brand can be empty if needed, but must have 5 columns) |
| "Invalid Cost/Price format" | Contains letters, symbols, or invalid numbers | Use only numbers like 50, 50.00, or 50.5 |
| "Item Code already exists" | That SKU/Item Code is already in the system | Use a different, unique item code |
| "No data found in file" | File is empty or all rows are empty | Make sure file has data in rows 2 onwards |
| "Unable to open Excel file" | File format is wrong | Make sure it's .xlsx format, not .xls |

## Step-by-Step Import Process

1. Go to **Products → Import** in the system
2. Click **"Choose File"**
3. Select your prepared Excel or CSV file
4. Select the **Store** where products should be added
5. Click **"Import Products"**
6. Review:
   - ✓ "Successfully imported X products" = Success!
   - ✗ Error message = Fix the listed rows and try again
7. Go to **Products → Manage Products** to verify

## Still Not Working?

If products still don't appear:

1. **Check the Store**: Go to Manage Products and filter by the store you selected during import
2. **Check for errors**: Look at the error message for specific row numbers
3. **Verify data types**: Make sure Cost and Price are numbers, not text that looks like numbers
4. **File format**: Re-save your file as .xlsx (Excel format)
5. **No zero quantities**: Imported products have quantity = 0 (this is normal)

## Example: Complete Valid Import File

**File: products.xlsx**

| A | B | C | D | E |
|---|---|---|---|---|
| Brand | Item Code | Description | Cost of Goods | Selling Price |
| ABC Inc | LAP-001 | Dell Laptop XPS 15 | 800 | 999.99 |
| ABC Inc | MON-001 | Dell Monitor 27" 4K | 200 | 349.99 |
| Tech Solutions | MOU-001 | Logitech Wireless Mouse | 25 | 49.99 |
| Tech Solutions | KEY-001 | Mechanical Keyboard RGB | 50 | 89.99 |
| Premium | USB-001 | USB-C Hub 7 Port | 30 | 59.99 |

This file would import 5 products successfully because:
- All columns are present and filled
- No empty required fields
- All prices and costs are valid numbers
- All Item Codes are unique
- No special characters or symbols

## Tips for Success

✓ Always include Row 1 headers
✓ Start data in Row 2
✓ Use .xlsx format for Excel files
✓ Use .csv format if exporting from another system
✓ Double-check Item Codes are unique before importing
✓ Test with a small file first (2-3 products)
✓ Use a spreadsheet application to create the file (not Notepad)
✓ Close the file after preparing it

Questions? Check the Product Import Guide for more details.
