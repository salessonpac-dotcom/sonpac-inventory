# Supplier Inventory Import System
## Complete Documentation

### Overview
The Inventory System now supports a **fixed 11-column supplier inventory import format**. This allows you to bulk import supplier inventory data from CSV or Excel files directly into your product database.

### Column Structure (Required Order)

| # | Column Name | Data Type | Required | Format | Example |
|---|-------------|-----------|----------|--------|---------|
| 1 | **Supplier** | Text | ✓ Yes | Company Name | Synergy Supply Co. |
| 2 | **Brand** | Text | Optional | Brand Name | Aluminum Brand |
| 3 | **Item Code** | Text | ✓ Yes | Unique Product Code | ALU-001 |
| 4 | **Description** | Text | ✓ Yes | Product Description | Aluminum Foil Roll 25m |
| 5 | **Balance** | Number | Optional | Quantity (integer) | 100 |
| 6 | **Cost of Goods** | Number | ✓ Yes | Unit Price | 375.00 |
| 7 | **Selling Price** | Number | ✓ Yes | Retail Price | 480.00 |
| 8 | **Actual Inventory** | Number | Optional | Current Stock | 95 |
| 9 | **Qty of Actual Inventory** | Number | Optional | Stock Quantity | 95 |
| 10 | **Units** | Text | Optional | Measurement Unit | Box/Bundle |
| 11 | **Amount per Item (COG)** | Number | Optional | Per-Unit Cost | 3.75 |

### Required Fields

The following fields **MUST** be provided for each row:
- **Supplier** - The supplier/company name (Column 1)
- **Item Code** - Unique product identifier (Column 3) - **Must be UNIQUE** across all imports
- **Description** - Product name/description (Column 4)
- **Cost of Goods** - Purchase/cost price (Column 6)
- **Selling Price** - Retail/selling price (Column 7)

### Optional Fields

These fields enhance product data but can be left blank:
- **Brand** - Product brand (auto-matched or created if not exists)
- **Balance** - Opening balance quantity
- **Actual Inventory** - Physical inventory count
- **Qty of Actual Inventory** - Actual stock quantity
- **Units** - Unit of measurement (Box, Bundle, Roll, etc.)
- **Amount per Item (COG)** - Per-unit cost breakdown

### File Format Requirements

#### CSV Format Specification
- **Encoding:** UTF-8
- **Delimiter:** Comma (,)
- **Text Qualifier:** Double quotes (")
- **Header Row:** First row must contain exact column headers
- **Data Rows:** Start from row 2
- **File Extension:** .csv

Example CSV Structure:
```
Supplier,Brand,Item Code,Description,Balance,Cost of Goods,Selling Price,Actual Inventory,Qty of Actual Inventory,Units,Amount per Item (COG)
Synergy Supply Co.,Aluminum Brand,ALU-001,Aluminum Foil Roll 25m,100,375.00,480.00,95,95,Box/Bundle,3.75
Quality Imports Ltd.,Steel Brand,STL-001,Steel Sheet Grade A,80,500.00,650.00,75,75,Sheet,5.00
```

#### Excel Format Specification
- **Format:** .xlsx (recommended) or .xls
- **Sheet:** First sheet (sheet1) is used automatically
- **Header Row:** First row must contain exact column headers
- **Data Rows:** Start from row 2
- **Data Types:** 
  - Text columns: Can contain any characters
  - Number columns: Use numeric values (decimals use . or ,)

### Numeric Field Formatting

For numeric fields (Cost, Price, Quantities), the system accepts:
- Standard format: `375.00`, `100`
- European format: `375,00`, `100`
- With spaces: `375 . 00`, ` 100 `
- Currency formats will be automatically cleaned

**Valid examples:**
- `375.00` ✓
- `375,00` ✓
- `375` ✓
- `$375.00` ✓ (currency symbol removed)
- `" 375.50 "` ✓ (spaces trimmed)

### Item Code Uniqueness

⚠️ **CRITICAL:** Each Item Code (Column 3) **MUST BE UNIQUE** across all import rows.

- If a duplicate Item Code is detected, that row will be **SKIPPED**
- Check for duplicates in your source file before importing
- Use a combination of supplier prefix + product ID for uniqueness:
  - Example: `SYN-ALU-001`, `QI-STL-001`, etc.

### Brand Handling

- If a Brand is provided and exists in the system, it is automatically linked
- If a Brand is provided but doesn't exist, it is **automatically created**
- If Brand column is left blank, the product is created without brand association
- Brands are case-sensitive: "Aluminum Brand" ≠ "aluminum brand"

### Import Process

#### Step 1: Prepare Your File
1. Arrange your data in the exact 11-column order
2. Ensure all required fields are filled
3. Remove any duplicate Item Codes
4. Save as CSV or XLSX format

#### Step 2: Upload File
1. Navigate to Products → Import in the menu
2. Click "Choose File" and select your prepared file
3. Select the Supplier (Store) name for this batch of products
4. Click "Import Products"

#### Step 3: Review Results
- **Success Message:** Shows number of products successfully imported
- **Error Message:** Shows first 5 errors and total error count
- Check the import debug log at `/application/logs/import_debug.log` for detailed diagnostics

### Error Handling

Common errors and resolutions:

| Error | Cause | Solution |
|-------|-------|----------|
| "No data rows found" | File is empty or only has headers | Ensure your file has data rows starting from row 2 |
| "Expected 11 columns, found X" | Wrong column count | Verify the file has exactly 11 columns in the correct order |
| "Missing Item Code" | Column 3 is empty | Item Code is required for every row |
| "Missing Description" | Column 4 is empty | Description is required for every row |
| "Duplicate Item Code" | Item Code already exists | Use unique codes; check previously imported row |
| "Invalid numeric format" | Cost/Price not a valid number | Use format like 375.00 or 375 |
| "Database error saving product" | Server-side issue | Check server logs or contact support |

### Database Storage

When a product is imported, the following data is stored:
- **SKU/Item Code:** Stored in `sku` field (unique constraint)
- **Product Name:** From Description column
- **Cost Price:** From Cost of Goods column
- **Price:** From Selling Price column
- **Quantity:** From Balance column
- **New Fields:**
  - `balance` - Opening stock balance
  - `actual_inventory` - Physical inventory count
  - `qty_actual_inventory` - Actual stock quantity
  - `units` - Unit of measurement
  - `amount_per_item_cog` - Per-unit cost

### Testing Your Import

Use the provided template file: `supplier_import_template.csv`

This template includes:
- 10 sample products from different suppliers
- Proper formatting for all field types
- Examples of both filled and optional fields
- Realistic data structure for testing

**To test:**
1. Download the template from the Import page
2. Add 1-2 more rows with your test data
3. Upload through the Import Products page
4. Verify products appear in the Products list
5. Check product details for complete data

### Batch Import Tips

- **File Size:** No strict limit, but 1000+ rows may take a few minutes
- **Memory:** System can handle Excel files up to 50MB
- **Performance:** For very large imports (5000+ rows), consider splitting into multiple files
- **Suppliers:** Keep "Supplier" values consistent across imports (same company = same name)

### Troubleshooting

**Issue: "Nothing happened" after upload**
- Check browser console for JavaScript errors (F12)
- Verify file size is under 100MB
- Try a smaller test file (5-10 rows)
- Wait a few seconds - large imports can take time

**Issue: Products imported but with missing data**
- Check the debug log: `application/logs/import_debug.log`
- Verify all required fields were filled
- Confirm numeric fields don't contain text characters

**Issue: Import appears to hang**
- Very large files on slower servers can take 1-2 minutes
- The page will redirect on completion
- Check the log file to see progress

### Support

For detailed import information:
- **Debug Log:** `application/logs/import_debug.log` (cleared with each import)
- **Template:** Download from Import Products page
- **Documentation:** This file and online help

### Change Log

#### Latest Update - Supplier Inventory Format
- Changed from 5-column flexible format to fixed 11-column supplier format
- Renamed "Store" terminology to "Supplier"
- Renamed "SKU" to "Item Code" throughout system
- Added 5 new inventory fields: balance, actual_inventory, qty_actual_inventory, units, amount_per_item_cog
- Improved numeric cleaning for international number formats
- Enhanced error messages with specific column references
- Added automatic database schema validation

---
**Last Updated:** 2025  
**System Version:** Inventory System with Supplier Import v1.0
