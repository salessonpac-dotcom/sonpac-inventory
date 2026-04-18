# Product Import Guide

## Overview
Your Inventory System now supports importing products from both **CSV** and **Excel** files (.xlsx format). This makes it much easier to add multiple products at once.

## Supported File Formats

### CSV Files (.csv)
- Comma-separated values format
- Can be created and edited in Excel, Google Sheets, or any text editor
- Recommended for best compatibility

### Excel Files (.xlsx)
- Modern Microsoft Excel format
- Automatically extracts data from the first sheet
- Handles shared strings and data types properly

**Note:** Legacy Excel (.xls) files will require conversion to .xlsx or CSV format.

## File Format Requirements

Your import file must have the following structure:

### Required Columns (in order):
1. **Name** - Product name (required)
2. **SKU** - Stock Keeping Unit, unique identifier (required)
3. **Price** - Product price as a decimal number (required) - e.g., 100.50, 99.99
4. **Quantity** - Stock quantity as a whole number (required) - e.g., 10, 25
5. **Description** - Product description (optional)

### Example:
```
Name,SKU,Price,Quantity,Description
Laptop,LAP-001,999.99,5,High-performance laptop
Monitor,MON-001,299.99,12,27 inch LED display
Keyboard,KEY-001,79.99,25,Mechanical gaming keyboard
Mouse,MOU-001,49.99,30,Wireless mouse
```

## How to Import

1. Navigate to **Products → Import** in your inventory system
2. Click **"Choose File"** and select your CSV or Excel file
3. Select the **Store** where these products will be added
4. Click **"Import Products"** button
5. Review the import summary with success/error counts

## Creating an Import File

### Using Excel:
1. Open Excel and create your columns: Name, SKU, Price, Quantity, Description
2. Enter your product data (one product per row, starting from row 2)
3. Save as CSV format (.csv) or keep as Excel (.xlsx)
4. Upload to the system

### Using Google Sheets:
1. Create a new sheet with the columns: Name, SKU, Price, Quantity, Description
2. Enter your product data
3. Click **File → Download → Comma-separated values (.csv)**
4. Upload to the system

### Using a Text Editor:
1. Create a text file with the following format (each row on a new line):
   ```
   Name,SKU,Price,Quantity,Description
   Product 1,SKU001,100.00,10,Description here
   Product 2,SKU002,150.00,20,Another description
   ```
2. Save as `.csv` file
3. Upload to the system

## Validation Rules

During import, the system will validate:

✓ **Required Fields**: Name, SKU, Price, and Quantity must not be empty
✓ **Price Format**: Must be a valid number (e.g., 100.50, not "$100.50")
✓ **Quantity Format**: Must be a whole number (e.g., 10, not "10.5")
✓ **Unique SKUs**: Each SKU must be unique in your system
✓ **File Format**: Only CSV and Excel (.xlsx) files accepted

## Error Handling

If there are errors during import:
- The system will show you the specific rows and error messages
- Successfully imported products are still saved
- Fix the errors in your file and try importing again
- Duplicate SKUs will be skipped (won't overwrite existing products)

## Tips for Success

1. **Download the Template**: Use the provided sample template to ensure correct formatting
2. **Check for Duplicates**: Make sure SKUs don't already exist in your system
3. **Validate Numbers**: Ensure prices and quantities are valid numbers
4. **Use Consistent Format**: Use the exact column order: Name, SKU, Price, Quantity, Description
5. **Save Before Upload**: Save your file before uploading
6. **One Store at a Time**: Select the correct store before importing

## Troubleshooting

**"Only CSV and Excel files are allowed"**
- Ensure your file has the correct extension (.csv or .xlsx)
- Don't use .xls (convert to .xlsx first)

**"Missing required fields"**
- Check that you have data in Name, SKU, Price, and Quantity columns
- Ensure the header row is included

**"Invalid price/quantity format"**
- Remove currency symbols ($ € £) and letters from price
- Use decimal point for prices (e.g., 99.99 not 99,99)
- Use whole numbers for quantities (e.g., 10 not 10.5)

**"SKU already exists"**
- The system has a product with the same SKU
- Either skip that product or use a different SKU

## Default Values for Imported Products

When importing, the following values are set automatically:
- **Availability**: Active (1)
- **Attributes**: None
- **Brands**: None
- **Categories**: None
- **Image**: None

You can edit these after import if needed using the Edit Product feature.

## Need Help?

For issues or questions, contact your system administrator or check the system logs for detailed error information.
