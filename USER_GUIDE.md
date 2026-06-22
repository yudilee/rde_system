# RDE Application User Guide

## 1. Overview

RDE (Rudy Darma Engineering) is an Inventory and Job Costing system originally written in FoxPro for DOS and rewritten as a modern web application. It is used to manage inventory transactions, purchasing, job costing, scheduling, sales, and accounting for a manufacturing or workshop environment.

### Tech Stack

- **Backend**: Laravel 12 (PHP 8.x)
- **Frontend**: Blade templates, Tailwind CSS, Alpine.js
- **Database**: SQLite (development) / MySQL (production)
- **Build**: Vite

### Target Users

| Role     | Description                                 |
| -------- | ------------------------------------------- |
| Admin    | Full system access, user management, delete |
| Operator | Create, edit, and view records              |
| Viewer   | Read-only access                            |

---

## 2. Getting Started

### Login URL

Open your browser and navigate to the application URL (e.g. `http://localhost:8000` or your production domain). The login page will appear.

### Default Credentials

After a fresh installation, the following default account is created:

- **Email**: `admin@admin.com`
- **Password**: `password`

**You must change the password after first login.**

### Registration

New users can be registered only by an admin user through the **Users** page under System Management. There is no public self-registration.

### Navigation

After login, the sidebar displays the main menu groups:

- **Dashboard** -- KPI overview and Live Production Dashboard
- **Master** -- Parts (with Multi-UOM conversions), Customers, Vendors, Employees, Accounts, Groups, Account Mappings, Material Groups
- **Inventory** -- Transactions, Stock Take (with auto adjustments), FIFO Layers, Average Costs, Stock Differences, Part Replacements
- **Purchasing** -- Requisitions (PR), Purchase Orders (PO), Goods Receipts (GR), Material Requisitions, Requisition Orders, Material Requirements, Material Lists, Transaction Reports
- **Jobs** -- Job Orders (with BOM explosion), Contracts, Contract Jobs, Job Descriptions, Job Desc Codes, Job Operations, Job Profiles, Job Materials, Job Details, Job Deliveries, Job Units, Timeline, BOM (Bill of Materials), Kanban Production Board, Gantt Chart
- **Scheduling** -- Job Schedule, Time Recording, Schedule Templates, Schedule Employees, Time Hindrances, Time In, Time Kiosk
- **Finance** -- AP, AR, Tax In, Tax Out, Ledgers, Ledger Adjustments, Giro In, Giro Out, Down Payments, Customer Payments, Vendor Payments, General Entries, Other Transactions, Garansi Faktur, Gap Faktur, Vendor Period Balances
- **Sales** -- Prospects, Visit History, Proformas, Proforma Materials
- **Reports** -- Stock Valuation, Purchasing, Sales, Job Costing, Transaction Register, AP Aging, AR Aging, Inventory Movement, General Ledger, Trial Balance, Income Statement, Balance Sheet, Cash Flow, BOM Cost Analysis, Vendor Performance
- **System** -- Number Sequences, Constants, User Sessions, Activity Logs (with value diffs), Audit Logs, Database Documentation, Users, Approval Workflows, Period Closing, Production Stages

### Dark Mode Toggle

Click the moon/sun icon in the top navigation bar to toggle dark mode. Your preference is saved in `localStorage` and persists across sessions.

---

## 3. Master Data Management

Master data records serve as the foundation for all transactions and operations.

### 3.1 Parts

Manage inventory items and UOM conversions.

- **Fields**: Part Number (Part#), Description, Stock Quantity (Base UOM), Unit, Pricing (Buy Price, Sell Price), Category, Account, UOM Conversions
- **Features**: Add, edit, view, list, search, CSV export, delete (admin)
- **Multi-UOM Setup**: On the Edit page, use the **UOM Conversions** panel to define custom conversion factors for secondary UOMs (e.g. define `BOX` with factor `10` where 1 `BOX` = 10 `PCS`).
- **Search**: By Part# or Description
- **Sort**: Click column headers

### 3.2 Customers

Manage customer records.

- **Fields**: Customer Number, Name, Address, Phone, Email, Contact Person
- **Features**: Add, edit, view, list, search, CSV export, delete (admin)

### 3.3 Vendors

Manage vendor/supplier records.

- **Fields**: Vendor Number, Name, Contact, Address, Phone, Email, Payment Terms
- **Features**: Add, edit, view, list, search, CSV export, delete (admin)

### 3.4 Employees

Manage employee records.

- **Fields**: Employee Number, Name, Job Title, Department, Rate
- **Features**: Add, edit, view, list, delete (admin)

### 3.5 Accounts

Chart of accounts for financial reporting.

- **Fields**: Account Code, Description, Type (Asset, Liability, Equity, Revenue, Expense)
- **Features**: Add, edit, view, list, search

### 3.6 Groups

Part grouping for categorization.

- **Fields**: Group Name
- **Features**: Add, edit, view, list, delete (admin)
- **Usage**: Parts can belong to a group for filtering and reporting

### 3.7 Account Mappings

Links general ledger accounts to inventory transaction types. This determines which accounts are debited/credited for each transaction type.

- **Fields**: Transaction Type, Debit Account, Credit Account
- **Features**: Add, edit, view, list

### 3.8 Material Groups

Group codes used to categorize materials.

- **Fields**: Code, Description
- **Features**: Add, edit, view, list

---

## 4. Inventory Management

### 4.1 Transactions

Record inventory movements. Each transaction has a type code that determines its accounting treatment.

**Access**: Inventory > Transactions

**Fields**: Transaction Number, Date, Type, Part, Quantity, Unit Price, Total, Reference, Notes

**Features**:
- Add new transaction (select type from dropdown)
- Edit/view/list/search
- Print Delivery Order and Invoice from show page
- CSV export
- Delete (admin)

### 4.2 Stock Take

Physical stock counting.

**Access**: Inventory > Stock Take

**Features**:
- Create stock take sessions
- Record physical counts per part
- System auto-calculates differences
- Generate adjustment transactions from stock take results

### 4.3 FIFO Layers

View the First-In-First-Out cost layers for each part.

**Access**: Inventory > FIFO Layers

- Each layer shows: Date, Quantity In, Unit Cost, Remaining Qty
- Helps verify cost allocation and remaining layers

### 4.4 Average Costs

View calculated weighted average cost per part.

**Access**: Inventory > Average Costs

- Shows: Part#, Description, Quantity, Total Cost, Average Cost

### 4.5 Stock Differences

Compare system quantity vs physical quantity.

**Access**: Inventory > Stock Differences

- Lists all parts where physical count differs from system
- Shows variance in quantity and value

### 4.6 Part Replacements

Track substitute/replacement parts.

**Access**: Inventory > Part Replacements

- Define alternate parts that can replace a given part
- Useful when original parts are out of stock

---

## 5. Purchasing

### 5.1 Purchase Requisitions (PR)

Internal requests to purchase parts. Supports multi-UOM conversions and approval workflows.

**Access**: Purchasing > Requisitions

**Features**:
- Create PR with line items in alternative transactional UOMs
- Submit for approval (triggers approval workflow check and notifies approvers)
- Status tracking (Draft, Submitted, Approved, Ordered, Fulfilled, Rejected, Cancelled)
- Link PR to PO and view the downstream document graph

### 5.2 Purchase Orders (PO)

Create purchase orders to vendors. Can be generated automatically from approved Requisitions.

**Access**: Purchasing > Purchase Orders

**Features**:
- Select vendor, load approved Requisition items, or add line items manually
- Input quantities in transactional UOM and price per transactional UOM (base price computed internally)
- Print PO as PDF (click "Print PO" on show page)
- Submit for approval and track Odoo-style status transitions (Draft, Submitted, Approved, Confirmed, Sent to Vendor, Partially Received, Fully Received, Invoiced, Rejected, Cancelled)
- Receive against PO (creates Goods Receipt)

### 5.2A Goods Receipts (GR)

Record physical receipt of materials against a Purchase Order.

**Access**: Purchasing > Goods Receipts

**Features**:
- Load PO details to auto-populate lines
- Record quantities received in transactional UOM
- Post receipt:
  - System converts transactional quantities to Base UOM and increases `parts.stock_qty`
  - Calculates base unit cost (`unit_cost / conversion_factor`) and posts journal entries in the General Ledger
  - Automatically advances PO status to `partial_received` or `received`

### 5.2B Procurement Automation & Planning

Auto-calculate shortages and create requisitions for production requirements.

**Access**: Jobs > Job Orders > View Job (click "Plan Procurement")

**Features**:
- Triggers BOM explosion for the job
- Compares required quantities in Base UOM against current warehouse stock
- Aggregates shortages and allows batch creation of Purchase Requisitions

### 5.3 Material Requisitions

Request materials from the warehouse for internal use.

**Access**: Purchasing > Material Requisitions

- Used to move materials to production
- Tracks what was requested vs issued

### 5.4 Requisition Orders

Link purchase requisitions to purchase orders.

**Access**: Purchasing > Requisition Orders

- View PR-PO mappings
- Manage fulfillment status

### 5.5 Material Requirements

Job-driven material needs, calculated from job descriptions and profiles.

**Access**: Purchasing > Material Requirements

- Auto-generated from active jobs
- Shows required vs available quantities

### 5.6 Material Lists

Predefined lists of materials per job description.

**Access**: Purchasing > Material Lists

- Define bill of materials per job type

### 5.7 Transaction Reports

Report on vendor-related transactions.

**Access**: Purchasing > Transaction Reports

- Filter by vendor, date range, transaction type

---

## 6. Job Operations / Job Costing

### 6.1 Job Orders

Create and manage jobs (work orders).

**Access**: Jobs > Job Orders

**Fields**: Job Number, Customer, Date, Description, Status, Contract reference, Job Units, BOM

**Features**:
- Add, edit, view, list, search
- Print SPK (Work Order) as PDF -- click "Print SPK" on show page
- Status management (Draft, Confirmed, In Production, On Hold, Completed, Delivered, Cancelled)
- **BOM Explosion on Confirmation**: When status transitions to `confirmed`, the system automatically explodes the linked BOM, sets up material requirements, reserves stock, and spawns default Job Units starting at the initial stage.
- Timeline accessible from show page

### 6.1A Bill of Materials (BOM) & Routing

Predefine multi-level structures and routing operations for manufactured items.

**Access**: Jobs > BOM

**Features**:
- Manage BOM headers with types: `manufactured`, `semi_finished`, `phantom`, `purchased`
- Link BOM lines to parts with transactional units and custom `conversion_factor` (e.g. 5 `PCS` or 1 `BOX` of 10)
- Link routing profile to define sequence of operations (e.g., Cutting, Welding, Assembly)
- Track versions and revisions (recomputes revision number and logs exact line changes on edit)
- Estimate total BOM cost based on average or last purchase cost of component parts

### 6.2 Contracts

Manage contract-based jobs.

**Access**: Jobs > Contracts

- Create contracts with customers
- Set contract value and terms

### 6.3 Contract Jobs

Job line items within a contract.

**Access**: Jobs > Contract Jobs

- Each contract can have multiple job line items
- Tracks quantity, price, and status per line

### 6.4 Job Descriptions

Define job types with a code and description.

**Access**: Jobs > Job Descriptions

- Reusable templates for common job types
- Used when creating job orders

### 6.5 Job Desc Codes

Position-based coding system for job descriptions.

**Access**: Jobs > Job Desc Codes

### 6.6 Job Operations

Operations within a job description (e.g., Cutting, Welding, Assembly).

**Access**: Jobs > Job Operations

- Each operation can have labor rate, time estimate, and sequence

### 6.7 Job Profiles

Predefined job cost profiles.

**Access**: Jobs > Job Profiles

- Package operations, materials, and overhead into profiles
- Apply profiles to job orders for quick setup

### 6.8 Job Materials

Materials per job description.

**Access**: Jobs > Job Materials

- Define which materials are needed for each job description
- Used by Material Requirements to calculate needs

### 6.9 Job Details

Detailed cost breakdown per job unit.

**Access**: Jobs > Job Details

- Shows material cost, labor cost, overhead, and total cost per unit

### 6.10 Job Deliveries

Track delivery of completed jobs to customers.

**Access**: Jobs > Job Deliveries

- Record delivery date, quantity delivered, delivery note number

### 6.11 Job Units

Track individual units within a job order.

**Access**: Jobs > Job Units

**Status values**:
- **W** = Work (unit is waiting/being worked on)
- **P** = Progress (unit is in progress)
- **F** = Finish (unit is completed)

Status changes are auto-logged to the unit and job order timelines.

**Features**:
- View units per job
- Change status
- Timeline accessible from show page

### 6.11A Kanban Production Board

Manage shop floor movement of Job Units across customized production stages.

**Access**: Jobs > Production Board (or `/production/board`)

**Features**:
- Group active Job Units by stage column (e.g. Prep, Painting, Assembly, QC)
- Card badges indicate customer, job code, and late SLA status
- Drag or click to advance cards:
  - Transition details modal displays stage checklists
  - Enforces mandatory checklist compliance
  - Restricts transitions to specified roles (e.g. only supervisor can advance to QC)
  - Auto-calculates next stage SLA planned completion date

### 6.11B Gantt Chart

Visualize active jobs and schedule timelines.

**Access**: Jobs > Gantt Chart (or `/production/gantt`)

**Features**:
- Interactive chronological calendar view of active job orders and units
- Colors indicate stage and identify SLA delays

### 6.12 Timeline

Activity feed with comments and notes per job/unit.

**Access**: Jobs > Timeline (also accessible from Job Order and Job Unit show pages)

**Features**:
- Add comments and notes
- View auto-logged status changes and stage transitions
- Attach files to timeline entries
- Filter by job or unit

---

## 7. Scheduling & Time Tracking

### 7.1 Schedules

Plan and view job schedules.

**Access**: Scheduling > Schedules

- Create schedule entries linked to job orders
- View calendar/schedule view

### 7.2 Schedule Templates

Reusable schedule patterns.

**Access**: Scheduling > Schedule Templates

- Define common schedule patterns (e.g., daily, weekly)

### 7.3 Schedule Employees

Assign employees to schedule entries.

**Access**: Scheduling > Schedule Employees

- Map employees to work schedules

### 7.4 Time Records

Record time spent on jobs.

**Access**: Scheduling > Time Records

- Employee, job, date, hours worked
- Used for labor cost calculation

### 7.5 Time Hindrances

Track delays and issues.

**Access**: Scheduling > Time Hindrances

- Record reasons for delays
- Categorize issues

### 7.6 Time In

Time entry / attendance data.

**Access**: Scheduling > Time In

- Clock-in/clock-out records

### 7.7 Time Kiosk

Operator attendance and task logging kiosk.

**Access**: `/time-kiosk` (standalone endpoint)

- Streamlined interface for shop-floor operators
- Select operator name and scan/select Job Unit
- Click single-button to start or stop work on the current operation
- Automatically records labor hours into Time Records for real-time costing

---

## 8. Finance & Accounting

### 8.1 AP (Accounts Payable)

Money owed to vendors.

**Access**: Finance > AP

- Track vendor invoices
- Payment status (Unpaid, Paid, Partial)
- Link to purchase orders

### 8.2 AR (Accounts Receivable)

Money owed by customers.

**Access**: Finance > AR

- Track customer invoices
- Payment status
- Link to sales transactions

### 8.3 Tax In (PPN Masukan)

Input tax (VAT on purchases).

**Access**: Finance > Tax In

- Record tax invoices received
- Track tax claim status

### 8.4 Tax Out (PPN Keluaran)

Output tax (VAT on sales).

**Access**: Finance > Tax Out

- Record tax invoices issued
- Track tax reporting

### 8.5 Ledgers

General ledger entries.

**Access**: Finance > Ledgers

- View all journal entries
- Filter by account, date range

### 8.6 Ledger Adjustments

Adjust ledger balances.

**Access**: Finance > Ledger Adjustments

- Correct posting errors
- Reclassify amounts

### 8.7 Giro In

Incoming giro/bank notes received.

**Access**: Finance > Giro In

- Track giro/bank notes from customers
- Status: Pending, Cleared, Bounced

### 8.8 Giro Out

Outgoing giro/bank notes issued.

**Access**: Finance > Giro Out

- Track giro/bank notes to vendors
- Status: Pending, Cleared, Bounced

### 8.9 Down Payments

Prepayments made or received.

**Access**: Finance > Down Payments

- Track down payments on POs (to vendors) and sales orders (from customers)

### 8.10 Customer Payments

Payments received from customers.

**Access**: Finance > Customer Payments

- Record payments against AR invoices
- Multiple payment methods (cash, transfer, giro)

### 8.11 Vendor Payments

Payments made to vendors.

**Access**: Finance > Vendor Payments

- Record payments against AP invoices

### 8.12 General Entries

Journal entries.

**Access**: Finance > General Entries

- Debit/credit entries to any accounts
- Used for manual adjustments

### 8.13 Other Transactions

Miscellaneous financial transactions.

**Access**: Finance > Other Transactions

### 8.14 Garansi Faktur

Invoice warranty tracking.

**Access**: Finance > Garansi Faktur

- Monitor warranty periods on invoices
- Alert on expiring warranties

### 8.15 Gap Faktur

Invoice gap analysis.

**Access**: Finance > Gap Faktur

- Identify gaps in invoice sequences

### 8.16 Vendor Period Balances

Monthly vendor balance tracking.

**Access**: Finance > Vendor Period Balances

- View ending balances per vendor per period

### 8.17 General Ledger Posting & Mappings

Link transaction records to accounting.

- **Automatic Postings**: Real-time debits and credits are posted to the general ledger upon:
  - Goods Receipts (debit Inventory Asset, credit AP Accrual Clearing)
  - Sales Deliveries (debit AR Asset, credit Revenue; debit COGS Expense, credit Inventory Asset)
  - Stock Take Adjustments (debit Stock Differences Expense, credit Inventory Asset)
- **Account Mappings**: Configure default accounts for transaction types at `Master > Account Mappings` (e.g. map `RECV` to inventory debit and clearing credit)

### 8.18 Period Closing & Locks

Recalculate costs and lock accounting periods.

**Access**: Settings > Period Closing

- **Validation**: System checks for unsubmitted/open transactions or requisitions in the target month and outputs errors
- **Cost Calculation**: Runs cost recalculations (re-evaluates Average Cost and FIFO costing layers in base UOM)
- **Freeze**: Updates the `CLOSED_PERIOD` constant and locks the period. Any write actions in the locked period are blocked by the `period.lock` middleware

---

## 9. Sales & CRM

### 9.1 Prospects

Sales leads and contacts.

**Access**: Sales > Prospects

- Track potential customers
- Contact information, notes, status

### 9.2 Visit History

Sales visit records.

**Access**: Sales > Visit History

- Record sales visits to prospects/customers
- Date, purpose, notes, follow-up

### 9.3 Proformas

Cost estimates / quotations.

**Access**: Sales > Proformas

- Create proforma invoices for customer quotations
- Add line items (materials, services)
- Print/export

### 9.4 Proforma Materials

Materials in proformas.

**Access**: Sales > Proforma Materials

- Detailed material breakdown within proformas

## 9A. Customer Portal

Secure portal for customers to track jobs and billing.

**Access**: `/portal/login`

- **Authentication**: Customer logs in using their Customer Number and a unique PIN (configured on the Customer edit page)
- **Features**:
  - View real-time progress and stage of active Job Orders
  - Check job unit progress and view the production timeline
  - View and download invoices related to their jobs

---

## 10. Reports

### 10.1 Stock Valuation

**Access**: Reports > Stock Valuation

- Inventory value by general ledger account
- Low stock alerts
- CSV export

### 10.2 Purchasing Report

**Access**: Reports > Purchasing

- Purchase orders filtered by date range
- Summaries by vendor

### 10.3 Sales Report

**Access**: Reports > Sales

- Monthly sales with cost and profit analysis
- Compare periods

### 10.4 Job Costing

**Access**: Reports > Job Costing

- Cost breakdown per job
- Material, labor, overhead, total
- CSV export

### 10.5 Transaction Register

**Access**: Reports > Transaction Register

- Detailed transaction log
- Filter by transaction type, date range, part

### 10.6 AP Aging

**Access**: Reports > AP Aging

- Outstanding payables by vendor
- Aging buckets (30, 60, 90+ days)
- CSV export

### 10.7 AR Aging

**Access**: Reports > AR Aging

- Outstanding receivables by customer
- Aging buckets

### 10.8 Inventory Movement

**Access**: Reports > Inventory Movement

- Part movement summary
- Inflow, outflow, and balance per period

### 10.9 General Ledger

**Access**: Reports > General Ledger

- Full ledger detail by account
- Date range filter

### 10.10 Trial Balance

**Access**: Reports > Trial Balance

- All accounts with debit/credit totals
- Period filter

### 10.11 Income Statement (P&L)

**Access**: Reports > Income Statement

- Revenue vs expenses by period
- Net profit/loss

### 10.12 Balance Sheet

**Access**: Reports > Balance Sheet

- Assets, liabilities, and equity
- As-of date

### 10.13 Cash Flow

**Access**: Reports > Cash Flow

- Cash inflows and outflows
- Operating, investing, financing categories

### 10.14 BOM Cost Analysis

**Access**: Reports > BOM Cost Analysis

- Computes total estimated cost of materials for active BOMs
- Uses live Average Cost or Last Purchase Price of component parts

### 10.15 Vendor Performance

**Access**: Reports > Vendor Performance

- Evaluates vendor metrics: on-time delivery rate, average lead time, and quantity accuracy

---

## 11. System Management

### 11.1 Dashboard

**Access**: Dashboard (home page after login)

**KPI Cards**:
- Total Parts
- Total Customers
- Total Vendors
- Active Jobs
- Low Stock Items
- Inventory Value
- Open POs
- AR Balance
- AP Balance
- MTD Sales
- MTD Purchases

**Additional**:
- Charts (sales trends, inventory movement)
- Recent transactions list
- Quick links

### 11.2 Number Sequences

**Access**: System > Number Sequences

Configure auto-numbering for:
- Transaction numbers
- Job order numbers
- PO numbers
- PR numbers
- Customer numbers
- Vendor numbers
- and more

**Format**: Define prefixes, suffixes, padding length, and starting number.

### 11.3 Constants

**Access**: System > Constants

System-wide parameters such as:
- Company name, address
- Tax rates
- Default accounts
- Application settings

### 11.4 User Sessions

**Access**: System > User Sessions

View currently active user sessions. Admin can force-terminate sessions.

### 11.5 Activity Logs

**Access**: System > Activity Logs

Log of all user actions:
- Who did what
- Timestamp
- IP address
- Affected record

### 11.6 Audit Logs

**Access**: System > Audit Logs

System-level audit trail for compliance.

### 11.7 Database Documentation

**Access**: System > Database Documentation

Field-level metadata documentation for all database tables.

### 11.8 Users

**Access**: System > Users (admin only)

Manage user accounts:
- Add new users
- Edit user details
- Assign roles (Admin, Operator, Viewer)
- Reset passwords
- Enable/disable accounts

### 11.9 Approval Workflows

Configure multi-step approvals for procurement documents.

**Access**: Settings > Approval Workflows

- Define step sequences and threshold ranges (e.g., Step 1 for $0-$1,000, Step 2 for $1,000-$5,000)
- Assign specific users or user roles as authorized approvers for each step
- Approved/Rejected actions log automatically to the document's workflow panel and timeline

### 11.10 Production Stages Configuration

Define shop floor stages and transition routes.

**Access**: Settings > Production Stages

- Configure stage sequence, color, SLA (planned days), and start/terminal flags
- Define transition paths (e.g., `Prep` -> `Painting`)
- Configure required user roles and mandatory checklist items per transition

---

## 12. Features & Workflows

### 12.1 Batch Operations

Select multiple records using the checkboxes on any index page. Click "Delete Selected" to batch-delete records. This action is restricted to admin users only.

### 12.2 CSV Export

Click "Export CSV" button on any index page to download a CSV file containing the current dataset. The export respects any active search filters.

### 12.3 Search & Sort

- Use the search box on index pages to filter records
- Click column headers to sort ascending/descending
- Search and sort work together (search within sorted results)

### 12.4 Dark Mode

- Click the moon/sun icon in the top navigation bar
- Preference is saved in `localStorage` and persists across sessions

### 12.5 Timeline / Activity Feed

Accessible from:
- Job Order show page
- Job Unit show page

**Features**:
- Add text comments
- Add notes
- View auto-logged status changes
- Attach files to entries

### 12.6 Job Unit Status Flow

Each unit follows this status progression:

| Code | Status     | Description                        |
| ---- | ---------- | ---------------------------------- |
| W    | Work       | Unit is being worked on            |
| P    | Progress   | Unit is in progress                |
| F    | Finish     | Unit is completed                  |

Status changes are automatically logged to the timeline.

### 12.7 Print PDF

The application generates PDF documents for the following:

| Document             | Location                        | Button       |
| -------------------- | ------------------------------- | ------------ |
| SPK (Work Order)     | Job Order show page             | Print SPK    |
| PO (Purchase Order)  | Purchase Order show page        | Print PDF    |
| Invoice              | Transaction show page           | Print Invoice|
| Delivery Order       | Transaction show page           | Print DO     |

PDF generation uses the browser's print functionality or a server-side PDF library.

### 12.8 Import from DBF (Legacy Data)

To import legacy data from FoxPro DBF files:

```bash
# Import all data
php artisan app:import-all

# Import individual modules
php artisan app:import-parts
php artisan app:import-customers
php artisan app:import-vendors
php artisan app:import-transactions
php artisan app:import-jobs
```

DBF files must be placed in the configured import directory (see system constants). Run imports in the correct order to respect foreign key relationships.

### 12.9 Chained Workflow Panels & Document Links

Modern documents display a workflow panel at the top.

- **Actions**: Shows next available transition buttons based on current status and user role
- **Document Links Graph**: Interactive component showing all linked upstream and downstream documents (e.g. shows Requisition -> Purchase Order -> Goods Receipt -> AP Invoice path)

### 12.10 Global Search

Quick access search across modules.

- Press `Ctrl + F` (or click search in top bar) to open the modal
- Returns matching records across Parts, Job Orders, PRs, POs, and Customers

### 12.11 Notifications (Bell dropdown)

Real-time notifications about system events.

- Accessible from navigation bar bell icon
- Alerts users to pending approvals, status changes, or assigned work tasks

### 12.12 Activity Log Value Diffs

Audit trail detailing before/after changes.

- Displays detailed field-level comparison of old vs new values for all updates

---

## 13. Costing Methodology

### 13.1 FIFO (First In, First Out)

Inventory valuation and Cost of Goods Sold (COGS) are calculated using the FIFO method. When parts are issued or sold, the cost is taken from the oldest remaining inventory layer. The FIFO layers are visible in Inventory > FIFO Layers.

### 13.2 Average Cost

The weighted average cost per part is calculated as:

```
Average Cost = Total Cost of All Layers / Total Quantity in All Layers
```

View average costs in Inventory > Average Costs.

### 13.3 Job Costing

Each job is costed as:

```
Total Job Cost = Material Cost + Labor Cost + Overhead Cost
```

- **Material Cost**: Cost of materials issued to the job (FIFO-based)
- **Labor Cost**: Hours tracked via Time Records x Employee Rate
- **Overhead Cost**: Applied based on overhead rate or fixed amount

### 13.4 Cost Calculation

Cost calculations run as batch processes, typically executed per accounting period. The system recomputes:

- FIFO layer allocations
- Average costs
- Job cost summaries
- COGS for sales transactions

### 13.5 Multi-UOM Costing Integration

The system supports transactions in alternative units of measure (UOM) while maintaining absolute financial costing precision in the part's Base UOM.

- **Base UOM Postings**: All FIFO layers and average costs are stored in the Base UOM (e.g. `PCS`)
- **Conversion Calculations**:
  - `Base Qty = Transaction Qty * Conversion Factor`
  - `Base Cost = Transaction Price / Conversion Factor`
- **Example**:
  - A part has base UOM `PCS` and alternate UOM `BOX` (factor: 10)
  - Purchasing 5 `BOX` at `$100.00` per `BOX` translates to:
    - Stock quantity increases by 50 `PCS`
    - A FIFO layer is posted for 50 `PCS` at `$10.00` per `PCS`
    - Financial journals debit Inventory for `$500.00` and credit AP Clearing for `$500.00`

---

## 14. Transaction Types Reference

| Type | Code | Description             |
| ---- | ---- | ----------------------- |
| 00   | RECV | Receipt (purchase receiving) |
| 09   | RTV  | Retour Vendor (return to vendor) |
| 10   | TRF  | Transfer (warehouse transfer) |
| 11   | SLS  | Sales                   |
| 18   | SR   | Sales Retour            |
| 19   | TRR  | Transfer Retour         |
| 20   | ADJ+ | Positive Adjustment (stock increase) |
| 21   | ADJ- | Negative Adjustment (stock decrease) |
| 22   | SCR  | Scrapping               |
| 17   | MTC  | MT Component (material issue to production) |

Each transaction type is mapped to specific general ledger accounts via Account Mappings (Master > Account Mappings).

---

## 15. Roles & Permissions

| Role     | Capabilities                                                       |
| -------- | ------------------------------------------------------------------ |
| Admin    | Full access. Create, read, update, delete any record. Manage users and permissions. |
| Operator | Create, edit, and view records. Cannot delete records.             |
| Viewer   | Read-only access to all records. No create, edit, or delete.       |

Role-based permissions control:
- Menu visibility
- Button visibility (Add, Edit, Delete)
- API access

---

## 16. Troubleshooting & FAQ

### 16.1 How to reset a password

An admin user can reset any user's password via System > Users. Click "Edit" on the user, enter a new password in the password field, and save.

If you are locked out and have no admin access, run this command on the server:

```bash
php artisan app:reset-password --email=your@email.com --password=newpassword
```

### 16.2 How to import legacy data

1. Place the DBF files in the configured import directory (default: `storage/app/import/`)
2. Run the import commands (see Section 12.8)
3. Verify imported data in each module
4. Run cost calculation after import is complete

### 16.3 How to run tests

```bash
# Run all tests
php artisan test

# Run specific test file
php artisan test --filter=InventoryTest

# Run with coverage report
php artisan test --coverage
```

### 16.4 Common Issues and Solutions

**Q: I get a 404 error when trying to access a page.**
A: Check that you are logged in with the correct role. Some pages are restricted to certain roles.

**Q: The search is not returning results.**
A: Ensure you are searching by a searchable field (usually Part# or Description for parts, Name for customers/vendors).

**Q: CSV export does not download.**
A: Check your browser's popup blocker settings. Allow popups from the application domain.

**Q: PDF print shows no data.**
A: Ensure the record has all required fields filled in. Check that the PDF view template exists.

**Q: How do I change company information?**
A: Go to System > Constants and update the company name, address, and other parameters.

**Q: Why can't I delete a record?**
A: Only admin users can delete records. If you are an admin, check that the record is not referenced by other records (foreign key constraint).

**Q: The stock quantity is wrong.**
A: Run the stock reconciliation process or check the FIFO layers and transaction history for the part. If needed, create a stock adjustment transaction (type 20 or 21).

**Q: How do I add a new user?**
A: Go to System > Users (admin only) and click "Add User". Fill in the required fields and assign a role.

**Q: Database is slow.**
A: Ensure indexes are created on frequently searched columns. For MySQL, run `OPTIMIZE TABLE` periodically. Archive old transactions.

---

## Appendix A: Keyboard Shortcuts

(If implemented by the system)

| Shortcut | Action          |
| -------- | --------------- |
| Ctrl+S   | Save current form |
| Ctrl+F   | Focus search box |
| Esc      | Close modal / cancel |

---

## Appendix B: Database Backup

It is recommended to back up the database regularly:

```bash
# SQLite
cp database/database.sqlite database/backup/database-$(date +%Y%m%d).sqlite

# MySQL
mysqldump -u user -p database_name > storage/backup/backup-$(date +%Y%m%d).sql
```

## Appendix C: REST API & CLI Reference

### Sanctum-Authorized REST API

Use Bearer token authentication to access the following endpoints:

- `GET /api/jobs` — Retrieve active Job Orders
- `GET /api/jobs/{id}/units` — Retrieve Job Units associated with a job
- `PATCH /api/job-units/{id}/stage` — Update the production stage of a Job Unit
- `POST /api/time-records` — Submit a new employee labor time record
- `GET /api/parts/{part}/stock` — Retrieve current stock level and details of a part
- `POST /api/stock-takes/{id}/count` — Submit physical count measurements for a stock take session

### System CLI Commands

Run these Laravel Artisan commands on the server:

- `php artisan app:backup-database` — Exports database backup (auto-detects SQLite/MySQL and writes to backups folder)
- `php artisan app:reset-password --email=your@email.com --password=newpassword` — Force reset a user's password in case of lockout

---

Version: 2.0
Last updated: June 2026
