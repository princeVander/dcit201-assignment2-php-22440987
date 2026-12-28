# dcit201-assignment2-php-22440987


**Name:** Prince Kyei Baffour
**Student ID:** 22440987
**Repository:** https://github.com/princeVander/dcit201-assignment2-php-22440987

## Question 1: Encapsulation

### How to run

```
php q1-encapsulation/index.php
```

### Output

```
Valid score added: true
Valid score added: true
Score above 100 rejected: false
Duplicate course rejected: false
Badly formatted course rejected: false
Average: 78.5
Grade for DCIT 201: A
Grade for DCIT 204: B
Grade for missing course: N/A
Caught empty name: Name cannot be empty
Caught private scores access: Cannot access private property StudentRecord::$scores
Caught readonly studentId change: Cannot modify readonly property StudentRecord::$studentId
```

### Difference between private and readonly

private- limits access to inside the class but allows changes via methods; readonly - allows initialization once and forbids any later changes.

### Why $studentId is public and readonly while $scores is private

`$studentId` is safe to read but must never change; `$scores` must only change through `addScore()` to enforce validation rules.

## Question 2: Inheritance

### How to run

```
php q2-inheritance/index.php
```

### Output

```
Milk 1L (FD-002) - GHS 25.00 | Expiry: 2024-01-01
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expiry: 2027-12-31
Blender (EL-001) - GHS 350.00 | Warranty: 12 months
Samsung A15 (SP-001) - GHS 1800.00 | Warranty: 24 months | Storage: 128GB
Expired food expired? Yes
Fresh food expired? No
After 10% discount: Samsung A15 (SP-001) - GHS 1620.00 | Warranty: 24 months | Storage: 128GB
SmartPhone instanceof Product: Yes
Parent class of SmartPhone: ElectronicItem
Parent class of ElectronicItem: Product
```

### Why SmartPhone can use $this->name but not $this->sku


`$name` is `protected`, so subclasses inherit direct access to it. `$sku` is `private` to `Product`, so subclasses cannot access it directly and must use the inherited `getSku()` method.



### Error when overriding getSku() in FoodItem

```
PHP Fatal error:  Cannot override final method Product::getSku() in /workspaces/dcit201-assignment2-php-22440987/q2-inheritance/FoodItem.php on line 29
```



## Question 3: Polymorphism
 
 ### How to run

 ```

 php q3-polymorphism/index.php

 ```

 ### Output

 ```

 Amount: GHS 100.00 | Method: Mobile Money (MTN) | Fee: GHS 1.00 | Total: GHS 101.00
 Amount: GHS 100.00 | Method: Card ending 3456 | Fee: GHS 2.50 | Total: GHS 102.50
 Amount: GHS 100.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 100.00
 Amount: GHS 100.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 103.50
 Caught invalid phone: Phone number must be 10 digits starting with 0

 ```

 ### How checkout() handles all payment types without checking their class

 `checkout()` accepts any `PaymentMethod` interface object. Each class implements `getName()` and `getFee()` differently, so PHP calls the actual object's method at run time.
 ```

 ```markdown
 ### Why Network is a backed enum

 `Network` is a backed enum with string values so each case is restricted to valid network names while still providing a string value via `$network->value`.
 ```


## Question 4: Abstraction
### How to run

```

php q4-abstraction/index.php

```

### Output

```

Extension: csv
studentId,name,score
22440987,Prince Kyei Baffour,85
22440988,Ama Mensah,92
Total records: 2 | Generated on 2026-12-27

Extension: md
studentId       |  name.                 |score
|---|---|---|
22440987        |Prince Kyei Baffour     |85
22440988        | Ama Mensah             | 92
Total records: 2| Generated on 2026-12-27|

Caught error: Cannot instantiate abstract class ReportExporter

```

### Why ReportExporter is an abstract class while Exportable is an interface
```
ReportExporter` is an abstract class because it provides shared state (`$title`, 
$date`), uses the `Timestampable` trait, shares common code (`export()`, `formatFooter()`), and forces subclasses to implement formatting methods. `Exportable` is an interface because it only defines a contract (`export()`, `getFileExtension()`) without state or implementation.
```


## AI statement

I used Claude AI to better understand instructions and detect bugs in code