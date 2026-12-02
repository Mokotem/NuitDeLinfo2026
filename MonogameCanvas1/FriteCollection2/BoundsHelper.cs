using Microsoft.Xna.Framework;
using System;
using System.Collections;


namespace FriteCollection2
{

    public static class BoundHelper
    {
        public static float AlignToFloat(Align a, float width)
        {
            switch (a)
            {
                case Align.Left: return 0;
                case Align.Center: return width / 2f;
                case Align.Right: return width;
                default: return 0;
            };
        }
        /*

        public static int AlignToInt(Align a, int width)
        {
            return a switch
            {
                Align.Left => 0,
                Align.Center => rounds2(width / 2f),
                Align.Right => width,
                _ => 0
            };
        }
        */

        public static Vector2 BoundToVector(Bounds b, float width, float height)
        {
            switch(b)
            {
                case Bounds.TopLeft: return new Vector2(0, 0);
                case Bounds.Top: return new Vector2(width / 2f, 0);
                case Bounds.TopRight: return new Vector2(width, 0);

                case Bounds.Left: return new Vector2(0, height / 2f);
                case Bounds.Center: return new Vector2(width / 2f, height / 2f);
                case Bounds.Right: return new Vector2(width, height / 2f);

                case Bounds.BottomLeft: return new Vector2(0, height);
                case Bounds.Bottom: return new Vector2(width / 2f, height);
                case Bounds.BottomRight: return new Vector2(width, height);

                default:  throw new System.Exception("aaaaaa");
            };
        }

        public static Point BoundToPoint(Bounds b, float width, float height)
        {
            Vector2 v = BoundToVector(b, width, height);
            return new Point((int)Math.Round(v.X), (int)Math.Round(v.Y));
        }
        /*

        public static Vector2 Normalize(Bounds b, float width)
        {
            float sqrt = width / Math.Sqrt(2);
            return b switch
            {
                Bounds.TopLeft => new Vector2(-sqrt, -sqrt),
                Bounds.Top => new Vector2(0, -width),
                Bounds.TopRight => new Vector2(sqrt, -sqrt),

                Bounds.Left => new Vector2(-width, 0),
                Bounds.Center => Vector2.Zero,
                Bounds.Right => new Vector2(width, 0f),

                Bounds.BottomLeft => new Vector2(-sqrt, sqrt),
                Bounds.Bottom => new Vector2(0, width),
                Bounds.BottomRight => new Vector2(sqrt, sqrt),

                _ => throw new System.Exception("aaaaaa")
            };
        }

        public static Point BoundToPoint(Bounds b, int width, int height)
        {
            return b switch
            {
                Bounds.TopLeft => new Point(0, 0),
                Bounds.Top => new Point(rounds2(width), 0),
                Bounds.TopRight => new Point(width, 0),

                Bounds.Left => new Point(0, rounds2(height)),
                Bounds.Center => new Point(rounds2(width), rounds2(height)),
                Bounds.Right => new Point(width, rounds2(height / 2f)),

                Bounds.BottomLeft => new Point(0, height),
                Bounds.Bottom => new Point(rounds2(width), height),
                Bounds.BottomRight => new Point(width, height),

                _ => throw new System.Exception("aaaaaa")
            };
        }

        public static Bounds Mirror(Bounds b)
        {
            return (b) switch
            {
                Bounds.TopLeft => Bounds.BottomLeft,
                Bounds.Top => Bounds.Bottom,
                Bounds.TopRight => Bounds.BottomRight,

                Bounds.BottomLeft => Bounds.TopLeft,
                Bounds.Bottom => Bounds.Top,
                Bounds.BottomRight => Bounds.TopRight,

                _ => b
            };
        }

        public static Align BoundsToAlignX(Bounds bound)
        {
            return bound switch
            {
                Bounds.TopLeft or Bounds.Left or Bounds.BottomLeft => Align.Left,
                Bounds.Top or Bounds.Center or Bounds.Bottom => Align.Center,
                _ => Align.Right,
            };
        }

        public static Align BoundsToAlignY(Bounds bound)
        {
            return bound switch
            {
                Bounds.Top or Bounds.TopLeft or Bounds.TopRight => Align.Left,
                Bounds.Left or Bounds.Center or Bounds.Right => Align.Center,
                _ => Align.Right,
            };
        }

        private static int rounds2(float value) => (int)Math.Round(value / 2f);

        public static Bounds FromAngle(float a)
        {
            while (a > Math.Pi * 2)
            {
                a -= Math.Pi * 2;
            }

            while (a < 0)
            {
                a += Math.Pi * 2;
            }

            int d = (int)Math.Round((a * 8) / (Math.Pi * 2)) % 8;

            return (d) switch
            {
                0 => Bounds.Right,
                1 => Bounds.TopRight,
                2 => Bounds.Top,

                3 => Bounds.TopLeft,
                4 => Bounds.Left,

                5 => Bounds.BottomLeft,
                6 => Bounds.Bottom,
                7 => Bounds.BottomRight,

                _ => Bounds.Center
            };
        }

        public static float ToAngle(Bounds b)
        {
            return (b) switch
            {
                Bounds.Right => 0f,
                Bounds.TopRight => -Math.Pi / 4f,
                Bounds.Top => -Math.Pi / 2f,

                Bounds.TopLeft => -(Math.Pi * 3f) / 4f,
                Bounds.Left => Math.Pi,

                Bounds.BottomLeft => (Math.Pi * 3) / 4f,
                Bounds.Bottom => Math.Pi / 2f,
                Bounds.BottomRight => Math.Pi / 4f,

                _ => 0f
            };
        }
        */
    }
}
