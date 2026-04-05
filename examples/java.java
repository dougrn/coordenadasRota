import java.net.http.HttpClient;
import java.net.http.HttpRequest;
import java.net.http.HttpResponse;
import java.net.URI;

/**
 * Exemplo: Java (Java 11+)
 * 
 * Compilar:
 *   javac Example.java
 * 
 * Executar:
 *   java Example
 */

public class Example {
    public static void main(String[] args) {
        String apiUrl = "http://localhost:8001/index.php";
        
        String jsonPayload = """
            {
                "origin": {
                    "lat": -26.3061504,
                    "lng": -49.5484928
                },
                "destination": {
                    "lat": -25.09911607451267,
                    "lng": -50.15834329783144
                }
            }
            """;

        try {
            HttpClient client = HttpClient.newHttpClient();
            
            HttpRequest request = HttpRequest.newBuilder()
                .uri(URI.create(apiUrl))
                .header("Content-Type", "application/json")
                .POST(HttpRequest.BodyPublishers.ofString(jsonPayload))
                .build();

            HttpResponse<String> response = client.send(
                request,
                HttpResponse.BodyHandlers.ofString()
            );

            if (response.statusCode() >= 400) {
                throw new RuntimeException(
                    "Erro HTTP " + response.statusCode() + ": " + response.body()
                );
            }

            // Parse simples (sem biblioteca JSON)
            String body = response.body();
            String[] numbers = body
                .replaceAll("[\\[\\]\\s]", "")
                .split(",");

            System.out.println("✓ Sucesso! Encontradas " + numbers.length + " rota(s):");
            for (int i = 0; i < numbers.length; i++) {
                System.out.println("  Rota " + (i + 1) + ": " + numbers[i] + " km");
            }

        } catch (Exception e) {
            System.err.println("✗ Erro: " + e.getMessage());
            System.exit(1);
        }
    }
}
