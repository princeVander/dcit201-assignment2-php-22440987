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
[paste later]
```

### Why SmartPhone can use $this->name but not $this->sku

[your answer]

### Error when overriding getSku() in FoodItem

```
[paste the error]
```

[explain the error]

## Question 3: Polymorphism

[same layout]

## Question 4: Abstraction

[same layout]

## AI statement

[which AI tools you used and how]