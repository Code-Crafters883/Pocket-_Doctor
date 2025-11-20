import java.sql.*;
import java.time.LocalDateTime;
import java.util.ArrayList;
import java.util.List;

class AppointmentRepository {
    private final Connection connection;

    public AppointmentRepository() {
        try {
            this.connection = DatabaseConnection.getConnection();
        } catch (SQLException e) {
            throw new RuntimeException("Failed to connect to webapp_db", e);
        }
    }

    void save(Appointment a) {
        String sql = "INSERT INTO appointments (patient_name, doctor, department, appointment_date, appointment_time, purpose, status) VALUES (?, ?, ?, ?, ?, ?, ?)";

        try (PreparedStatement stmt = connection.prepareStatement(sql)) {
            stmt.setString(1, a.patient.name);
            stmt.setString(2, a.doctor.name);
            stmt.setString(3, a.doctor.department);
            stmt.setDate(4, Date.valueOf(a.when.toLocalDate()));
            stmt.setTime(5, Time.valueOf(a.when.toLocalTime()));
            stmt.setString(6, a.purpose);
            stmt.setString(7, a.getStatus().toString());

            stmt.executeUpdate();

        } catch (SQLException e) {
            throw new RuntimeException("Failed to save appointment to webapp_db", e);
        }
    }

    Appointment find(long id) {
        String sql = "SELECT * FROM appointments WHERE id = ?";
        try (PreparedStatement stmt = connection.prepareStatement(sql)) {
            stmt.setLong(1, id);
            ResultSet rs = stmt.executeQuery();

            if (rs.next()) {
                return mapResultSetToAppointment(rs);
            }
        } catch (SQLException e) {
            throw new RuntimeException("Failed to find appointment", e);
        }
        return null;
    }

    List<Appointment> findAll() {
        List<Appointment> appointments = new ArrayList<>();
        String sql = "SELECT * FROM appointments ORDER BY appointment_date, appointment_time";

        try (PreparedStatement stmt = connection.prepareStatement(sql);
             ResultSet rs = stmt.executeQuery()) {

            while (rs.next()) {
                appointments.add(mapResultSetToAppointment(rs));
            }
        } catch (SQLException e) {
            throw new RuntimeException("Failed to fetch appointments from webapp_db", e);
        }
        return appointments;
    }

    void updateStatus(long id, Appointment.Status status) {
        String sql = "UPDATE appointments SET status = ? WHERE id = ?";
        try (PreparedStatement stmt = connection.prepareStatement(sql)) {
            stmt.setString(1, status.toString());
            stmt.setLong(2, id);
            stmt.executeUpdate();
        } catch (SQLException e) {
            throw new RuntimeException("Failed to update appointment status", e);
        }
    }

    void updatePrescription(long id, String prescription) {
        String sql = "UPDATE appointments SET prescription = ? WHERE id = ?";
        try (PreparedStatement stmt = connection.prepareStatement(sql)) {
            stmt.setString(1, prescription);
            stmt.setLong(2, id);
            stmt.executeUpdate();
        } catch (SQLException e) {
            throw new RuntimeException("Failed to update prescription", e);
        }
    }

    boolean isSlotBooked(Doctor doctor, LocalDateTime when) {
        String sql = "SELECT COUNT(*) FROM appointments WHERE doctor = ? AND department = ? AND appointment_date = ? AND appointment_time = ? AND status != 'CANCELLED'";

        try (PreparedStatement stmt = connection.prepareStatement(sql)) {
            stmt.setString(1, doctor.name);
            stmt.setString(2, doctor.department);
            stmt.setDate(3, Date.valueOf(when.toLocalDate()));
            stmt.setTime(4, Time.valueOf(when.toLocalTime()));

            ResultSet rs = stmt.executeQuery();
            if (rs.next()) {
                return rs.getInt(1) > 0;
            }
        } catch (SQLException e) {
            throw new RuntimeException("Failed to check slot availability", e);
        }
        return false;
    }

    private Appointment mapResultSetToAppointment(ResultSet rs) throws SQLException {
        LocalDateTime when = LocalDateTime.of(
                rs.getDate("appointment_date").toLocalDate(),
                rs.getTime("appointment_time").toLocalTime()
        );

        Patient patient = new Patient(rs.getString("patient_name"));
        Doctor doctor = new Doctor(rs.getString("doctor"), rs.getString("department"));
        Appointment appointment = new Appointment(patient, doctor, when, rs.getString("purpose"));

        appointment.setStatus(Appointment.Status.valueOf(rs.getString("status")));
        appointment.setPrescription(rs.getString("prescription"));

        return appointment;
    }
}