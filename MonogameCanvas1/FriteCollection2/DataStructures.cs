using Microsoft.Xna.Framework;
using Microsoft.Xna.Framework.Graphics;

/// <summary>
/// Un module 
/// </summary>
namespace FriteCollection2
{


    public interface IDraw
    {
        void Draw(SpriteBatch batch);
    }

    public delegate void DrawFunction(SpriteBatch batch);
    public delegate void DrawFunctionTraget(SpriteBatch batch, GraphicsDevice device);

    public enum Align
    {
        Left = -1, Center = 0, Right = 1
    }

    public enum Sides
    {
        Up, Down, Left, Right, Center
    }

    public enum Bounds
    {
        TopLeft, Top, TopRight,
        Left, Center, Right,
        BottomLeft, Bottom, BottomRight
    }

    public interface IHaveRectangle
    {
        Rectangle mRect { get; }
        float Depth { get; }
    }

}