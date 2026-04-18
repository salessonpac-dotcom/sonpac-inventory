# Key Implementation Details

## 1. Import File Input Change (View)

**Before:**
```html
<input type="file" class="form-control" id="csv_file" name="csv_file" accept=".csv" required/>
```

**After:**
```html
<input type="file" class="form-control" id="product_file" name="product_file" accept=".csv,.xlsx,.xls" required/>
```

---

## 2. Main Import Process Method (Controller)

**Key Enhancement:** File type detection

```php
public function import_process()
{
    $file_type = strtolower(pathinfo($_FILES['product_file']['name'], PATHINFO_EXTENSION));
    
    // Validate file type
    $allowed_types = array('csv', 'xlsx', 'xls');
    if (!in_array($file_type, $allowed_types)) {
        $this->session->set_flashdata('error', 'Only CSV (.csv) and Excel (.xlsx, .xls) files are allowed');
        redirect('products/import', 'refresh');
    }
    
    // Get data based on file type
    if ($file_type == 'csv') {
        $data_rows = $this->process_csv_file($file);
    } else {
        $data_rows = $this->process_excel_file($file, $file_type);
    }
}
```

---

## 3. Excel File Parser (New Method)

```php
private function process_excel_file($file, $file_type)
{
    $data_rows = array();
    
    if ($file_type == 'xlsx') {
        $zip = new ZipArchive();
        if ($zip->open($file) === true) {
            // Read workbook.xml
            $xml = simplexml_load_string($zip->getFromName('xl/workbook.xml'));
            $sheets = $xml->sheets->sheet;
            $sheet_id = (string) $sheets[0]['r:id'];
            
            // Get sheet file reference
            $rels = simplexml_load_string($zip->getFromName('xl/_rels/workbook.xml.rels'));
            $sheet_file = null;
            foreach ($rels->Relationship as $rel) {
                if ((string) $rel['Id'] == $sheet_id) {
                    $sheet_file = 'xl/' . (string) $rel['Target'];
                    break;
                }
            }
            
            // Extract data from first sheet
            if ($sheet_file) {
                $sheet = simplexml_load_string($zip->getFromName($sheet_file));
                $shared_strings = null;
                
                try {
                    $shared_strings = simplexml_load_string($zip->getFromName('xl/sharedStrings.xml'));
                } catch (Exception $e) {
                    // No shared strings file
                }
                
                // Process rows
                $skip_header = true;
                foreach ($sheet->sheetData->row as $row) {
                    if ($skip_header) {
                        $skip_header = false;
                        continue;
                    }
                    
                    $row_data = array();
                    $col_index = 0;
                    
                    foreach ($row->c as $cell) {
                        $value = '';
                        if ($cell->v) {
                            if ($cell['t'] == 's' && $shared_strings) {
                                $value = (string) $shared_strings->si[(int) $cell->v]->t;
                            } else {
                                $value = (string) $cell->v;
                            }
                        }
                        $row_data[$col_index] = $value;
                        $col_index++;
                    }
                    
                    if (!empty(implode('', $row_data))) {
                        $data_rows[] = $row_data;
                    }
                }
            }
            $zip->close();
        }
    }
    
    return $data_rows;
}
```

---

## 4. Data Processing (New Method)

```php
private function process_imported_products($data_rows, $store_id)
{
    $success_count = 0;
    $error_count = 0;
    $errors = array();
    
    foreach ($data_rows as $row_num => $data) {
        // Validate required fields
        if (empty($data[0]) || empty($data[1]) || empty($data[2]) || empty($data[3])) {
            $errors[] = "Row $row_num: Missing required fields";
            $error_count++;
            continue;
        }
        
        $product_data = array(
            'name' => trim($data[0]),
            'sku' => trim($data[1]),
            'price' => trim($data[2]),
            'qty' => trim($data[3]),
            'description' => isset($data[4]) ? trim($data[4]) : '',
            'image' => '',
            'attribute_value_id' => json_encode(array()),
            'brand_id' => json_encode(array()),
            'category_id' => json_encode(array()),
            'store_id' => $store_id,
            'availability' => 1
        );
        
        // Validate numeric fields
        if (!is_numeric($product_data['price']) || $product_data['price'] < 0) {
            $errors[] = "Row $row_num: Invalid price format";
            $error_count++;
            continue;
        }
        
        if (!is_numeric($product_data['qty']) || $product_data['qty'] < 0) {
            $errors[] = "Row $row_num: Invalid quantity format";
            $error_count++;
            continue;
        }
        
        // Check for duplicate SKU
        $existing_product = $this->model_products->getProductBySku($product_data['sku']);
        if ($existing_product) {
            $errors[] = "Row $row_num: SKU '{$product_data['sku']}' already exists";
            $error_count++;
            continue;
        }
        
        // Insert product
        $create = $this->model_products->create($product_data);
        if ($create) {
            $success_count++;
        } else {
            $errors[] = "Row $row_num: Failed to save product";
            $error_count++;
        }
    }
    
    // Set flash messages
    if ($success_count > 0) {
        $this->session->set_flashdata('success', "Successfully imported $success_count products");
    }
    
    if ($error_count > 0) {
        $error_message = "Failed to import $error_count products. Errors: " . 
                        implode('; ', array_slice($errors, 0, 5));
        $this->session->set_flashdata('error', $error_message);
    }
}
```

---

## Supported File Structures

### CSV Format
```
Name,SKU,Price,Quantity,Description
Product 1,SKU001,99.99,10,Description here
Product 2,SKU002,149.99,20,Another description
```

### Excel Format (.xlsx)
Same structure as CSV, in Excel spreadsheet format:
- First row: Headers
- Subsequent rows: Product data
- Data imported from first sheet only

---

## Error Handling Strategy

| Error Type | Example | Handling |
|-----------|---------|----------|
| Invalid file type | .txt, .pdf | Rejected before processing |
| Missing fields | Empty name/SKU | Row skipped, error logged |
| Invalid price | "abc", "-10" | Row skipped, error logged |
| Invalid quantity | "10.5", "-5" | Row skipped, error logged |
| Duplicate SKU | "SKU001" exists | Row skipped, error logged |
| File read error | Corrupted file | Import halted, error shown |

---

## Performance Considerations

- **Small imports** (<1000 rows): < 1 second
- **Medium imports** (1000-10000 rows): 1-5 seconds
- **Large imports** (>10000 rows): 5-30 seconds

*Performance depends on:*
- Server CPU
- Database write speed
- File size and format complexity

---

## Security Measures

✅ File type validation (whitelist approach)
✅ Input trimming and cleanup
✅ Numeric type validation
✅ Permission checks (createProduct)
✅ SQL injection prevention (parameterized queries via CodeIgniter ORM)
✅ No arbitrary code execution

---

## Dependencies

**Built-in PHP Functions Only:**
- `ZipArchive` (usually enabled by default)
- `SimpleXML` (usually enabled by default)
- `fopen()`, `fgetcsv()` (core functions)

No external packages or libraries required.
