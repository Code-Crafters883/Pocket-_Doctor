import java.sql.*;
import java.util.Scanner;

public class PHPBridge {
    private static Connection connection;

    public static void main(String[] args) {
        connectToPHPDatabase();
        showMenu();
    }

    public static void connectToPHPDatabase() {
        try {
            // Connect to the same database as your PHP website
            String url = "jdbc:mysql://localhost:3306/webapp_db";
            String user = "root";
            String password = "";

            Class.forName("com.mysql.cj.jdbc.Driver");
            connection = DriverManager.getConnection(url, user, password);
            System.out.println("✅ Connected to PHP website database: webapp_db");

        } catch (Exception e) {
            System.out.println("❌ Failed to connect: " + e.getMessage());
            System.exit(1);
        }
    }

    public static void showMenu() {
        Scanner scanner = new Scanner(System.in);

        while (true) {
            System.out.println("\n=== PHP-JAVA BRIDGE ===");
            System.out.println("1. View All Database Tables");
            System.out.println("2. View Appointments from PHP Website");
            System.out.println("3. Add New Appointment (Sync with PHP)");
            System.out.println("4. View Appointments in Your Java System");
            System.out.println("5. Exit");
            System.out.print("Choose: ");

            int choice = scanner.nextInt();
            scanner.nextLine();

            switch (choice) {
                case 1 -> showAllTables();
                case 2 -> viewPHPAppointments();
                case 3 -> addAppointment(scanner);
                case 4 -> viewJavaAppointments();
                case 5 -> {
                    System.out.println("Goodbye!");
                    return;
                }
                default -> System.out.println("Invalid choice!");
            }
        }
    }

    public static void showAllTables() {
        try {
            Statement stmt = connection.createStatement();
            ResultSet tables = stmt.executeQuery("SHOW TABLES");

            System.out.println("\n📊 Tables in webapp_db:");
            while (tables.next()) {
                String tableName = tables.getString(1);
                System.out.println(" - " + tableName);

                // Show table structure
                ResultSet columns = stmt.executeQuery("DESCRIBE " + tableName);
                while (columns.next()) {
                    System.out.println("   └─ " + columns.getString("Field") + " (" + columns.getString("Type") + ")");
                }
            }
        } catch (Exception e) {
            System.out.println("❌ Error: " + e.getMessage());
        }
    }

    public static void viewPHPAppointments() {
        try {
            Statement stmt = connection.createStatement();

            // Check what appointment tables exist
            String[] possibleTables = {"appointments", "appointment", "bookings", "booking"};
            String appointmentTable = null;

            for (String table : possibleTables) {
                ResultSet rs = stmt.executeQuery("SHOW TABLES LIKE '" + table + "'");
                if (rs.next()) {
                    appointmentTable = table;
                    break;
                }
            }

            if (appointmentTable == null) {
                System.out.println("❌ No appointment table found");
                return;
            }

            System.out.println("\n📅 Appointments from PHP Website (" + appointmentTable + "):");
            ResultSet rs = stmt.executeQuery("SELECT * FROM " + appointmentTable + " ORDER BY id DESC LIMIT 10");
            ResultSetMetaData meta = rs.getMetaData();
            int columnCount = meta.getColumnCount();

            // Print headers
            for (int i = 1; i <= columnCount; i++) {
                System.out.printf("%-20s", meta.getColumnName(i));
            }
            System.out.println();
            System.out.println("-".repeat(columnCount * 20));

            // Print data
            int count = 0;
            while (rs.next()) {
                for (int i = 1; i <= columnCount; i++) {
                    System.out.printf("%-20s", rs.getString(i));
                }
                System.out.println();
                count++;
            }

            if (count == 0) {
                System.out.println("No appointments found in database");
            }

        } catch (Exception e) {
            System.out.println("❌ Error viewing appointments: " + e.getMessage());
        }
    }

    public static void addAppointment(Scanner scanner) {
        try {
            System.out.println("\n➕ Add New Appointment (will sync with PHP website):");
            System.out.print("Patient Name: ");
            String patientName = scanner.nextLine();

            System.out.print("Doctor: ");
            String doctor = scanner.nextLine();

            System.out.print("Date (YYYY-MM-DD): ");
            String date = scanner.nextLine();

            System.out.print("Time (HH:MM): ");
            String time = scanner.nextLine();

            System.out.print("Purpose: ");
            String purpose = scanner.nextLine();

            // Try different table structures
            String[] insertQueries = {
                    "INSERT INTO appointments (patient_name, doctor_name, appointment_date, purpose, status) VALUES (?, ?, ?, ?, 'BOOKED')",
                    "INSERT INTO appointments (patient_name, doctor, date, time, purpose) VALUES (?, ?, ?, ?, ?)",
                    "INSERT INTO appointment (name, doctor, appointment_date, purpose) VALUES (?, ?, ?, ?)",
                    "INSERT INTO bookings (patient_name, doctor_name, appointment_datetime, notes) VALUES (?, ?, ?, ?)"
            };

            boolean success = false;
            for (String query : insertQueries) {
                try {
                    PreparedStatement pstmt = connection.prepareStatement(query, Statement.RETURN_GENERATED_KEYS);
                    pstmt.setString(1, patientName);
                    pstmt.setString(2, doctor);

                    if (query.contains("?, ?, ?, ?, ?")) {
                        pstmt.setString(3, date);
                        pstmt.setString(4, time);
                        pstmt.setString(5, purpose);
                    } else if (query.contains("appointment_datetime")) {
                        pstmt.setString(3, date + " " + time + ":00");
                        pstmt.setString(4, purpose);
                    } else {
                        pstmt.setString(3, date + " " + time + ":00");
                        pstmt.setString(4, purpose);
                    }

                    int affected = pstmt.executeUpdate();
                    if (affected > 0) {
                        ResultSet keys = pstmt.getGeneratedKeys();
                        if (keys.next()) {
                            int id = keys.getInt(1);
                            System.out.println("✅ Appointment added to database! ID: " + id);
                        }
                        success = true;
                        break;
                    }
                } catch (SQLException e) {
                    // Try next query
                    continue;
                }
            }

            if (!success) {
                System.out.println("❌ Could not insert appointment. Creating appointments table...");
                createAppointmentsTable();
                addAppointment(scanner); // Try again
            }

        } catch (Exception e) {
            System.out.println("❌ Error: " + e.getMessage());
        }
    }

    public static void createAppointmentsTable() {
        try {
            Statement stmt = connection.createStatement();
            String createTable = """
                CREATE TABLE IF NOT EXISTS appointments (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    patient_name VARCHAR(100) NOT NULL,
                    doctor_name VARCHAR(100) NOT NULL,
                    appointment_date DATETIME NOT NULL,
                    purpose TEXT,
                    status VARCHAR(20) DEFAULT 'BOOKED',
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                )
            """;
            stmt.execute(createTable);
            System.out.println("✅ Created appointments table");

            // Add sample doctors if needed
            stmt.execute("""
                CREATE TABLE IF NOT EXISTS doctors (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    name VARCHAR(100) NOT NULL,
                    department VARCHAR(50) NOT NULL
                )
            """);

            stmt.execute("""
                INSERT IGNORE INTO doctors (name, department) VALUES
                ('Dr. Jinnah', 'Cardiology'),
                ('Dr. Liaquat Ali Khan', 'Neurology'),
                ('Dr. Hamza', 'Cardiology'),
                ('Dr. Tan', 'Neurology'),
                ('Dr. Mohima', 'Neurology'),
                ('Dr. Batool', 'Dermatology')
            """);
            System.out.println("✅ Added sample doctors");

        } catch (Exception e) {
            System.out.println("❌ Error creating tables: " + e.getMessage());
        }
    }

    public static void viewJavaAppointments() {
        // This will show appointments from your Java system
        // We'll integrate with your existing code later
        System.out.println("\n📋 This will show appointments from your Java system");
        System.out.println("💡 We'll connect this after testing the database");
    }

    // Method to get connection for use in your Main.java
    public static Connection getConnection() {
        return connection;
    }
}