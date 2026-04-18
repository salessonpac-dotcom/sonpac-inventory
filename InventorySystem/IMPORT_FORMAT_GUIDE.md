# 12-Column Supplier Inventory Import Format
## Complete Integration Guide

### ✓ IMPLEMENTATION STATUS: COMPLETE

The inventory system has been fully updated to support a **12-column supplier inventory import format** that directly maps to the product display table.

---

## Column Mapping (Import ↔ Display)

| Position | Column Name | Import | Display | Type | Required |
|----------|------------|--------|---------|------|----------|
| 1 | Image URL | ✓ Col 1 | Column 1 (Image) | Text/URL | Optional |
| 2 | Supplier | ✓ Col 2 | Column 2 (Supplier) | Text | **Required** |
| 3 | Brand | ✓ Col 3 | Column 3 (Brand) | Text | Optional |
| 4 | Item Code | ✓ Col 4 | Column 4 (Item Code) | Text | **Required** |
| 5 | Description | ✓ Col 5 | Column 5 (Description) | Text | **Required** |
| 6 | Balance | ✓ Col 6 | Column 6 (Balance) | Number | Optional |
| 7 | Cost of Goods | ✓ Col 7 | Column 7 (Cost of Goods) | Number | **Required** |
| 8 | Selling Price | ✓ Col 8 | Column 8 (Selling Price) | Number | **Required** |
| 9 | Actual Inventory | ✓ Col 9 | Column 9 (Actual Inventory) | Number | Optional |
| 10 | Qty Actual Inventory | ✓ Col 10 | Column 10 (Qty Actual) | Number | Optional |
| 11 | Units | ✓ Col 11 | Column 11 (Units) | Text | Optional |
| 12 | Amount per Item (COG) | ✓ Col 12 | Column 12 (Amount/Item COG) | Number | Optional |

---

## Import Process Flow

```
CSV/XLSX File (12 Columns)
    ↓
File Upload to process_csv_file() or process_excel_file()
    ↓
Column Detection & Validation
    ↓
process_imported_products_new() - Maps columns to database fields
    ↓
Database Insert (products table)
    ↓
Products Display Query
    ↓
fetchProductData() - Returns 12-column format
    ↓
Browser Display (12-column table)
    ↓
✓ User sees imported products in perfect alignment
```

---

## File Format Specifications

### CSV Format
```
Image URL,Supplier,Brand,Item Code,Description,Balance,Cost of Goods,Selling Price,Actual Inventory,Qty of Actual Inventory,Units,Amount per Item (COG)
,Synergy Supply Co.,Aluminum Brand,ALU-001,Aluminum Foil Roll 25m,100,375.00,480.00,95,95,Box/Bundle,3.75
assets/images/img1.png,Quality Imports Ltd.,Steel Brand,STL-001,Steel Sheet Grade A,80,500.00,650.00,75,75,Sheet,5.00
```

**Notes:**
- First column (Image URL) can be left empty
- Dates/special characters don't need quotes (system handles them)
- Numbers can use . or , as decimal separator

### Excel Format
- **Filename:** .xlsx or .xls
- **Sheet:** First sheet automatically used
- **Header row:** Row 1 (exact column names required)
- **Data rows:** Start from Row 2
- **Column A:** Image URL (optional)
- **Column B:** Supplier (required)
- **Columns C-L:** Follow exact order as specified

---

## Required Fields Validation

**The following fields MUST be filled for each product:**

1. **Supplier** (Column 2) - Cannot be empty
2. **Item Code** (Column 4) - Cannot be empty and must be UNIQUE
3. **Description** (Column 5) - Cannot be empty
4. **Cost of Goods** (Column 7) - Must be numeric
5. **Selling Price** (Column 8) - Must be numeric

**If any required field is missing, that row will be SKIPPED with an error message.**

---

## Data Type Specifications

### Text Fields (Image URL, Supplier, Brand, Item Code, Description, Units)
- Can contain letters, numbers, spaces, special characters
- Max length: 255 characters for most fields
- Text automatically trimmed (leading/trailing spaces removed)
- Case-sensitive (Brand "Aluminum" ≠ "aluminum")

### Numeric Fields (Balance, Cost of Goods, Selling Price, Actual Inventory, Qty Actual, Amount/Item)
- **Accepted formats:**
  - `375` or `375.00` (decimal point)
  - `375,00` (European format)
  - ` 375 ` (with spaces - trimmed)
  - `$375.00` (currency symbol removed)
  - `375.00` (standard format)
  
- **Validation:** Must be convertible to valid number or field is set to 0

### Image URL Field (Optional)
- Format: `path/to/image.png` or full URL
- Relative to project root: `assets/images/product_image/filename.png`
- If empty, product displays with default/no image
- File must exist at specified path

---

## Uniqueness Constraints

### Item Code (Column 4) - CRITICAL
- **Every Item Code MUST be UNIQUE** across all products
- If Item Code already exists in system, that row is **SKIPPED**
- Check for duplicates before importing:
  ```
  ✓ Good: ALU-001, ALU-002, ALU-003 (different codes)
  ✗ Bad: ALU-001, ALU-001, ALU-002 (duplicate in same import)
  ```

### Supplier Name & Brand Name
- Not unique - same supplier/brand can appear in multiple rows
- Supplier names should be CONSISTENT across rows
- Brands are auto-created if they don't exist

---

## Brand Handling

**When a Brand name is provided:**

1. System searches for existing brand with that name
2. If found: Links product to existing brand
3. If NOT found: Automatically creates new brand
4. If left blank: Product created without brand

**Important:**
- Brand matching is case-sensitive
- "Aluminum Brand" ≠ "aluminum brand" (creates separate brands)
- Recommend standardizing brand names before import

---

## Import Error Handling

### Validation Sequence:
1. **File validation** - File type, size, readability
2. **Column validation** - At least 11 columns present
3. **Data validation** - Required fields filled
4. **Uniqueness validation** - Item Code not duplicate
5. **Format validation** - Numeric fields are valid numbers
6. **Database validation** - Can insert record

### Error Messages:
- **"No data rows found"** → File only has header row
- **"Expected minimum 11 columns, found X"** → File doesn't have enough columns
- **"Missing Item Code"** → Column 4 is empty
- **"Missing Description"** → Column 5 is empty
- **"Invalid Cost of Goods format"** → Column 7 not a valid number
- **"Invalid Selling Price format"** → Column 8 not a valid number
- **"Duplicate Item Code 'XXX'"** → Item Code already exists
- **"Database error saving product"** → Server-side database issue

### Success Handling:
- **"Successfully imported N products!"** → All rows processed successfully
- **"⚠ M products failed. [error details]"** → Some rows had errors (see first 5)

---

## Testing the Import

### Step 1: Download Template
1. Go to **Products → Import Products**
2. Click **"Download 12-Column Template"**
3. File: `supplier_import_template.csv`

### Step 2: Add Your Test Data
- Add 2-3 sample products to the template
- Ensure all required fields are filled
- Keep column order exact

### Step 3: Upload & Import
1. Select the file
2. Choose the Supplier (Store) name
3. Click **"Import Products"**
4. Wait for completion (large files may take 1-2 minutes)

### Step 4: Verify Results
1. Should see success message showing product count
2. Go to **Products → Manage Products**
3. Check that products appear in 12-column table
4. Verify all values are correctly displayed

---

## Database Schema

### products Table Columns (for reference):

**Core Fields:**
- `id` (Primary Key)
- `name` - Product name (from Description)
- `sku` - Item Code
- `image` - Image URL
- `description` - Product description
- `store_id` - Supplier/Store reference
- `brand_id` - Brand reference (JSON)

**Pricing & Inventory:**
- `price` - Selling Price (Column 8)
- `cost_price` - Cost of Goods (Column 7)
- `qty` - Quantity (from Balance)
- `balance` - Balance field (Column 6)
- `actual_inventory` - Actual Inventory (Column 9)
- `qty_actual_inventory` - Qty Actual (Column 10)
- `units` - Units (Column 11)
- `amount_per_item_cog` - Amount per Item (Column 12)

**Tracking:**
- `availability` - Active/Inactive status
- `attribute_value_id` - Attributes (JSON)
- `category_id` - Categories (JSON)

---

## Backward Compatibility

**The system accepts BOTH formats:**

| Format | Columns | Columns Starting With | Status |
|--------|---------|----------------------|--------|
| New | 12 | Image, Supplier, Brand, Item Code, Description... | ✓ Recommended |
| Legacy | 11 | Supplier, Brand, Item Code, Description... | ✓ Still Works |

**If 11-column file detected:**
- Image URL column is skipped
- All other columns shift accordingly
- Processing continues normally

---

## Performance & Limits

| Metric | Limit | Notes |
|--------|-------|-------|
| File Size | ~100 MB | System will auto-timeout on larger files |
| Rows per Import | 5000+ | Recommended max ~5000 rows per file |
| Processing Time | Varies | ~1 row per 10-100ms depending on server |
| Columns Required | 11 minimum | 12 recommended for full feature set |
| Item Code Length | 255 chars | Typically much shorter (10-20 chars) |

**For large imports (5000+ rows):**
- Consider splitting into multiple files
- Use the import 2-3 times sequentially
- Monitor server logs for performance

---

## Troubleshooting

### Issue: "Nothing happened" after upload
**Solutions:**
- Wait 2-3 minutes (large files need processing time)
- Check browser console (F12) for JavaScript errors
- Verify file size is under 100MB
- Try smaller test file first (10 rows)

### Issue: Products imported but data missing
**Solutions:**
- Check import debug log: `application/logs/import_debug.log`
- Verify all required fields are filled in your file
- Ensure numeric fields don't contain text
- Check for empty rows in the middle of file

### Issue: "Duplicate Item Code" errors for unique codes
**Solutions:**
- Check if Item Code already exists in system
- Use SQL query to search: `SELECT * FROM products WHERE sku LIKE '%CODE%'`
- Try different Item Code format
- Clear old test products before re-importing

### Issue: Products display but image not showing
**Solutions:**
- Check Image URL path is correct
- Verify image file exists at specified path
- Use relative path: `assets/images/product_image/filename.png`
- Leave column empty if no image available

---

## Example Import File

See `assets/supplier_import_template.csv` for working example with 10 sample products.

---

## Support & Debugging

**Debug information:**
- **Log file:** `application/logs/import_debug.log` (cleared with each import)
- **Contains:** Row-by-row processing details, errors, success counts
- **Check when:** Troubleshooting failed imports

**Commands to check logs:**
```bash
# View last 50 lines of import log
tail -50 application/logs/import_debug.log

# View entire import log
cat application/logs/import_debug.log
```

---

**Last Updated:** 2025 | **Version:** 1.2 - 12-Column Full Integration  
**Status:** ✓ PRODUCTION READY
