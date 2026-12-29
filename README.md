# dcit201-assignment2-php-22448160

# DCIT 201 Assignment 2 – PHP

## Introduction

This project is based on four important concepts in Object-Oriented Programming (OOP) using PHP. The aim was to understand how classes, objects, inheritance, interfaces, traits and abstract classes work in real-life situations.

The assignment is divided into four questions. Each question focuses on a different OOP concept, and I used `index.php` to test the different classes and methods I created.

---

## Question 1: Encapsulation – Student Academic Record

For this question, I created a `StudentRecord` class to store and manage a student's academic information.

The class stores the student's ID, name and course scores. It also has methods for adding scores, calculating the average and checking grades.

### What I implemented

- Used constructor property promotion to declare the student ID and name.
- Made the student ID `public readonly`, meaning it can be accessed from outside the class but cannot be changed after the object is created.
- Made the scores array `private` so that it cannot be accessed or changed directly from outside the class.
- Added `setName()` and `getName()` to update and retrieve the student's name.
- Added `addScore()` to check course codes, scores and duplicate courses before adding them.
- Added methods to retrieve a score, count the courses and calculate the average.
- Used a `match` expression in `getGrade()` to return the correct grade.

### Difference between private and readonly

`private` and `readonly` do different things.

- **Private:** Controls access. A private property can only be accessed directly from inside the class.
- **Readonly:** Prevents a property from being changed after it has been initialized.

I made `$studentId` public and readonly because the student ID needs to be visible outside the class, but it should not change once the record has been created.

I made `$scores` private because scores should only be added through the `addScore()` method. This allows the class to check each score before storing it and prevents someone from changing the scores directly.

### Testing

In `index.php`, I tested adding valid scores, entering a score above 100, adding a duplicate course and using an incorrectly formatted course code.

I also tested the average and grades. Using `try/catch`, I showed that an empty name is rejected, the private scores property cannot be accessed from outside, and the readonly student ID cannot be changed.

---

## Question 2: Inheritance – Campus Shop Products

For this question, I created a product system for a campus shop. The shop sells food items and electronics, including smartphones.

I used inheritance so that the different product classes could share common properties and methods without having to write the same code repeatedly.

### What I implemented

- Created a parent class called `Product`.
- Added the product name, price and SKU.
- Created `FoodItem` and `ElectronicItem` as child classes of `Product`.
- Created `SmartPhone` as a child class of `ElectronicItem`.
- Used `parent::__construct()` to call the constructor of the parent class.
- Used `parent::getSummary()` to build on the summary provided by the parent class.
- Added `isExpired()` to check whether a food item has expired.
- Added `applyDiscount()` to reduce the price of a product.

### Why SmartPhone can use $this->name but not $this->sku

The `$name` property is protected, while `$sku` is private.

A protected property can be accessed inside the class where it is declared and its child classes. This is why `SmartPhone` can access `$this->name`.

A private property can only be accessed directly inside the class where it was declared. Since `$sku` is private in `Product`, `SmartPhone` cannot access `$this->sku` directly.

However, it can still retrieve the SKU by using the public `getSku()` method inherited from `Product`.

### Why getSku() cannot be overridden

The `getSku()` method was declared as `final` in the parent class.

In PHP, a final method cannot be overridden by a child class. This prevents child classes from changing how that method works.

If I try to create another `getSku()` method inside `FoodItem`, PHP produces an error similar to:

```text
Fatal error: Cannot override final method Product\Product::getSku()
```

This is because the method was marked as final in the parent class.

### Testing

In `index.php`, I created two food items, one electronic item and one smartphone.

I printed their summaries, checked whether the food items had expired, applied a discount to the smartphone and printed its updated summary.

I also used `instanceof` and `get_parent_class()` to show the inheritance relationship between `SmartPhone` and `Product`.

---

## Question 3: Polymorphism – Checkout Payment Methods

For this question, I created a checkout system that accepts different payment methods: mobile money, card payment, cash and bank transfer.

The main idea was to make one `checkout()` function work with all four payment methods without checking which class was passed to it.

### What I implemented

- Created a backed enum called `Network` with MTN, Telecel and AirtelTigo.
- Created a `PaymentMethod` interface with `getName()` and `getFee()`.
- Created four classes that implement the interface:
  - `MobileMoney`
  - `CardPayment`
  - `CashPayment`
  - `BankTransfer`
- Added the correct payment fee to each class.
- Used validation to reject mobile money numbers that are not 10 digits starting with 0.
- Made the card payment name display only the last four digits of the card number.
- Created the `checkout()` function to display the payment method, amount, fee and total.

### How checkout() works without changing its code

The `checkout()` function accepts any object that implements the `PaymentMethod` interface.

Each payment class has its own version of `getName()` and `getFee()`. When `checkout()` calls these methods, PHP automatically uses the methods belonging to the object that was passed in.

For example, mobile money calculates a 1% fee, card payment calculates a 2.5% fee, cash has no fee and bank transfer charges GHS 3.50.

This is called polymorphism. It allows one function to work with different objects while each object provides its own behaviour.

### Adding a new payment method

If I wanted to add another payment method, such as a gift voucher, I would create a new class called `GiftVoucher` and make it implement the `PaymentMethod` interface.

I would then provide its own `getName()` and `getFee()` methods.

I would not need to change the existing `checkout()` function because it already works with any class that implements the interface.

### Testing

In `index.php`, I placed one object of each payment method in an array and called `checkout()` on each one using GHS 200.

I also calculated and printed the total of all the payment fees.

Finally, I used `try/catch` to show that an invalid mobile money number is rejected.

---

## Question 4: Abstraction – Report Exporters

For this question, I created a report exporting system that allows student lab scores to be exported in two different formats: CSV and Markdown.

Both formats use the same general steps, but the way the information is displayed is different.

### What I implemented

- Created an `Exportable` interface with `export()` and `getFileExtension()`.
- Created a `Timestampable` trait to add the date the report was generated.
- Created an abstract class called `ReportExporter`.
- Made `ReportExporter` implement the `Exportable` interface and use the `Timestampable` trait.
- Created abstract methods called `formatHeader()` and `formatRow()`.
- Created a final `export()` method that builds the complete report using the header, rows and footer.
- Created `CsvExporter` to separate values with commas.
- Created `MarkdownExporter` to display the report title as a heading and the data as a Markdown table.
- Created `saveReport()` to create an output folder if it does not exist and save the exported reports.

### Why export() is final while formatHeader() and formatRow() are abstract

I made `export()` final because both CSV and Markdown reports should follow the same steps when creating a report. The method gets the column names, formats each row and adds the footer.

Making it final prevents child classes from changing this process.

I made `formatHeader()` and `formatRow()` abstract because CSV and Markdown display their information differently. Each child class must provide its own way of formatting the headings and rows.

### Difference between the interface, abstract class and trait

These three features have different purposes:

**Interface**

The `Exportable` interface acts like a rule that classes must follow. Any class that implements it must provide the required `export()` and `getFileExtension()` methods.

**Abstract class**

The `ReportExporter` class provides common code that the CSV and Markdown exporters can share. It also contains abstract methods that the child classes must complete.

**Trait**

The `Timestampable` trait provides reusable code for adding a generated date to a report. It allows a class to use the `stamp()` method without having to inherit from another class.

### Testing

In `index.php`, I created three student score records and exported them using both the CSV and Markdown exporters.

I printed both reports and used `saveReport()` to save them inside the output folder.

I also used `try/catch` to demonstrate that `ReportExporter` cannot be instantiated directly because it is an abstract class.

The generated files are:

- `lab_scores.csv`
- `lab_scores.md`

Both files are stored inside `ReportExporters/output/`.

---

## Conclusion

Through this assignment, I was able to practise the four main OOP concepts in PHP: encapsulation, inheritance, polymorphism and abstraction.

I also learned how to use interfaces, traits, abstract classes, enums, constructors, access modifiers and exception handling.

The assignment helped me understand how these concepts can be used together to create code that is organised, reusable and easier to maintain.

---

## How to Run the Project

1. Make sure PHP 8.1 or a later version is installed.
2. Open the project folder in IntelliJ IDEA.
3. Open the terminal in the project folder.
4. Run the following command:

```bash
php index.php
```

5. The results of the tests will appear in the terminal.
6. The CSV and Markdown reports will be saved in the output folder.

## AI Assistance

AI tools (ChatGPT) were used during the development of this project to:

- Help identify and fix syntax errors encountered while writing the code.
- Troubleshoot issues encountered when pushing the project to GitHub.
- Provide reminders and references on the expected structure and appearance of certain code snippets.
- Assist in understanding and resolving coding errors encountered during development.
- To draft a Readme file 

All AI suggestions were reviewed and applied where appropriate as part of the development process.
