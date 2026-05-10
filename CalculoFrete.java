import java.util.Scanner;

public class CalculoFrete {
    public static void main(String[] args) {
        Scanner teclado = new Scanner(System.in);
        
        double taxaSaida = 50.00;
        double valorKm = 3.50;

        System.out.println("--- Simulador de Frete (Console Java) ---");
        System.out.print("Distância (km): ");
        double distancia = teclado.nextDouble();

        double total = taxaSaida + (distancia * valorKm);

        System.out.printf("O valor do frete é: R$ %.2f%n", total);
        teclado.close();
    }
}